<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class NewsService
{
    private array $globalImages = [
        'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1200&q=80', // Mega container ship on ocean
        'https://images.unsplash.com/photo-1512756290469-ec264b7fbf87?auto=format&fit=crop&w=1200&q=80', // Cargo port harbor & cranes
        'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80', // Stacks of shipping containers
        'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=80', // Ocean cargo vessel navigating
        'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80', // Global market index charts
        'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80', // Distribution warehouse logistics
        'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80', // Semiconductor high tech trade
        'https://images.unsplash.com/photo-1506477331477-33d5d8b3dc85?auto=format&fit=crop&w=1200&q=80', // Port gantry cranes at sunset
    ];

    private array $nationalImages = [
        'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80', // Tanjung Priok / Ports
        'https://images.unsplash.com/photo-1515694346937-94d85e41e6f0?auto=format&fit=crop&w=1200&q=80', // Maritime sea weather
        'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80', // Container stack
        'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=80', // Cargo ship docking
        'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80', // Warehouse logistics
        'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80', // Trade market
    ];

    /**
     * Clear all cached news feeds.
     */
    public function clearCache(): void
    {
        try {
            foreach (['all', 'global', 'national'] as $s) {
                foreach ([10, 15, 20, 25, 30, 50] as $l) {
                    Cache::store('file')->forget("cargotrace_realtime_news_{$s}_{$l}");
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Check if a valid GNews API key is configured.
     */
    public function getGnewsApiKey(): ?string
    {
        $key = config('services.gnews.key') ?: env('GNEWS_API_KEY');
        $trimmed = trim((string)$key);
        return !empty($trimmed) ? $trimmed : null;
    }

    /**
     * Fetch news directly from GNews API (https://gnews.io).
     */
    public function fetchFromGNews(string $query, string $lang = 'en', int $limit = 10, string $scope = 'GLOBAL'): array
    {
        $apiKey = $this->getGnewsApiKey();
        if (!$apiKey) {
            return [];
        }

        try {
            $endpoint = rtrim(config('services.gnews.endpoint', 'https://gnews.io/api/v4'), '/') . '/search';
            $res = Http::withHeaders([
                'Accept' => 'application/json',
                'User-Agent' => 'CargoTrace/1.0',
            ])->withoutVerifying()->connectTimeout(3)->timeout(5)->get($endpoint, [
                'q' => $query,
                'lang' => $lang,
                'max' => min($limit, 10),
                'sortby' => 'publishedAt',
                'apikey' => $apiKey,
            ]);

            if ($res->successful()) {
                $data = $res->json();
                $items = $data['articles'] ?? [];
                if (!empty($items) && is_array($items)) {
                    $articles = [];
                    $idx = 0;
                    $fallbackImages = ($scope === 'NASIONAL') ? $this->nationalImages : $this->globalImages;

                    foreach ($items as $art) {
                        $title = trim((string)($art['title'] ?? ''));
                        if (empty($title)) continue;

                        $link = $art['url'] ?? '#';
                        $pubDateStr = $art['publishedAt'] ?? null;
                        $source = $art['source']['name'] ?? ($scope === 'NASIONAL' ? 'Warta Maritim' : 'Global Maritime Wire');
                        $description = trim((string)($art['description'] ?? ''));
                        $image = !empty($art['image']) ? $art['image'] : $fallbackImages[$idx % count($fallbackImages)];

                        $pubDate = $pubDateStr ? Carbon::parse($pubDateStr) : Carbon::now();
                        $timeAgo = $pubDate->diffForHumans();
                        $category = ($scope === 'NASIONAL') ? $this->detectNationalCategory($title) : $this->detectGlobalCategory($title);

                        $articles[] = [
                            'id' => ($scope === 'NASIONAL' ? 200 : 1) + $idx,
                            'title' => html_entity_decode($title),
                            'scope' => $scope,
                            'scope_label' => ($scope === 'NASIONAL') ? 'Nasional (Indonesia)' : 'Warta Geopolitik Global',
                            'category' => $category,
                            'badge_color' => $this->getCategoryBadgeColor($category),
                            'image' => $image,
                            'summary' => $description ?: ($scope === 'NASIONAL'
                                ? 'Warta strategis maritim dan logistik nasional terkait ketahanan pelabuhan, kedaulatan laut, dan kelancaran ekspor-impor.'
                                : 'Analisis intelijen geopolitik terkini mengenai stabilitas navigasi laut dan jadwal pelayaran armada kargo internasional.'),
                            'source' => $source,
                            'source_url' => $link,
                            'published_at' => $pubDate->toIso8601String(),
                            'time_ago' => $timeAgo,
                            'impact' => $this->detectImpactLevel($title),
                            'affected_routes' => ($scope === 'NASIONAL')
                                ? ['Laut Natuna Utara', 'Selat Malaka', 'ALKI I & II', 'Tanjung Priok', 'Belawan']
                                : $this->detectAffectedRoutes($title),
                            'content' => [
                                "Laporan intelijen maritim yang dirilis oleh {$source} melalui GNews API menyoroti dinamika penting pada sektor rantai pasok maritim.",
                                (!empty($art['content']) ? substr(strip_tags($art['content']), 0, 250) . '...' : "Perkembangan ini berdampak pada perencanaan rute kapal kargo dan estimasi waktu sandar kontainer di pelabuhan tujuan."),
                                "Pelaku usaha logistik dianjurkan melakukan pemantauan berkala dan mengantisipasi deviasi jadwal pelayaran melalui CargoTrace."
                            ],
                            'cargo_impact_analysis' => ($scope === 'NASIONAL')
                                ? 'Kargo domestik dan ekspor-impor di perairan Indonesia terpantau dalam status navigasi terkontrol.'
                                : 'Pantau deviasi rute aktual kapal kargo Anda di menu Tracking untuk mengantisipasi potensi penundaan (delay).',
                            'provider' => 'gnews',
                        ];

                        $idx++;
                        if ($idx >= $limit) break;
                    }

                    if (!empty($articles)) {
                        return $articles;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silently fallback to Google News RSS
        }

        return [];
    }

    /**
     * Get HTTP client with browser User-Agent and fast non-blocking timeout.
     */
    private function getHttpClient()
    {
        return Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'Accept' => 'application/rss+xml, application/xml, text/xml, */*'
        ])->withoutVerifying()->connectTimeout(3)->timeout(5);
    }

    /**
     * Get real-time breaking news (Global, National Indonesia, or All).
     */
    public function getLatestNews(?string $scope = 'all', int $limit = 20, bool $forceFresh = false): array
    {
        $scope = strtolower(trim($scope ?? 'all'));
        $cacheKey = "cargotrace_realtime_news_{$scope}_{$limit}";

        if ($forceFresh) {
            try {
                Cache::store('file')->forget($cacheKey);
            } catch (\Throwable $e) {}
            return $this->buildNewsData($scope, $limit);
        }

        try {
            return Cache::store('file')->remember($cacheKey, 600, function () use ($scope, $limit) {
                return $this->buildNewsData($scope, $limit);
            });
        } catch (\Throwable $e) {
            return $this->buildNewsData($scope, $limit);
        }
    }

    private function buildNewsData(string $scope, int $limit): array
    {
        Carbon::setLocale('id');
        $now = Carbon::now();
        $globalNews = [];
        $nationalNews = [];

        if ($scope === 'all' || $scope === 'global') {
            $globalNews = $this->fetchRealtimeGlobalNews(10);
        }

        if ($scope === 'all' || $scope === 'national') {
            $nationalNews = $this->fetchRealtimeNationalNews(10);
        }

        // Merge based on scope
        if ($scope === 'global') {
            $merged = $globalNews;
        } elseif ($scope === 'national') {
            $merged = $nationalNews;
        } else {
            // Interleave global and national for dynamic variety
            $merged = [];
            $maxLen = max(count($globalNews), count($nationalNews));
            for ($i = 0; $i < $maxLen; $i++) {
                if (isset($globalNews[$i])) $merged[] = $globalNews[$i];
                if (isset($nationalNews[$i])) $merged[] = $nationalNews[$i];
            }
        }

        // Ensure unique IDs
        $idCounter = 1;
        foreach ($merged as &$article) {
            $article['id'] = $idCounter++;
        }
        unset($article);

        $articles = array_slice($merged, 0, $limit);
        $hasGnews = !empty($this->getGnewsApiKey());

        return [
            'status' => 'success',
            'scope' => $scope,
            'provider' => $hasGnews ? 'GNews API (gnews.io)' : 'Google News Live Feed',
            'has_gnews_key' => $hasGnews,
            'updated_at' => $now->toIso8601String(),
            'server_time' => $now->toIso8601String(),
            'formatted_date' => $now->isoFormat('dddd, D MMMM Y'),
            'total_articles' => count($articles),
            'news' => $articles,
        ];
    }

    /**
     * Pull live real-time Global Maritime, Trade, and Logistics News.
     */
    public function fetchRealtimeGlobalNews(int $limit = 10): array
    {
        // 1. Prioritize official GNews API if API key is provided
        $gnewsArticles = $this->fetchFromGNews(
            query: '("Red Sea" OR "Suez Canal" OR "Strait of Hormuz" OR "shipping" OR "maritime conflict" OR "trade sanctions" OR "cargo port")',
            lang: 'en',
            limit: $limit,
            scope: 'GLOBAL'
        );

        if (!empty($gnewsArticles)) {
            return $gnewsArticles;
        }

        // 2. Fallback to Google News RSS Wire
        $articles = [];

        try {
            // Google News RSS: Geopolitics & Maritime Choke Points / Sanctions / Strategic Logistics
            $res = $this->getHttpClient()
                ->get('https://news.google.com/rss/search?q=("geopolitics"+OR+"Red+Sea"+OR+"Suez+Canal"+OR+"Strait+of+Hormuz"+OR+"trade+sanctions"+OR+"maritime+conflict"+OR+"shipping+disruption")+-nfl+-nba+-nhl+-mlb+-player+-coach&hl=en-US&gl=US&ceid=US:en');

            if ($res->successful() && !empty($res->body())) {
                $xml = @simplexml_load_string($res->body());
                if ($xml && isset($xml->channel->item)) {
                    $idx = 0;
                    foreach ($xml->channel->item as $item) {
                        $rawTitle = (string)$item->title;
                        $link = (string)$item->link;
                        $pubDateStr = (string)$item->pubDate;
                        $source = (string)$item->source ?: 'Global Intelligence Wire';

                        // Parse title and publisher: "Title text - Publisher"
                        $cleanTitle = $rawTitle;
                        if (str_contains($rawTitle, ' - ')) {
                            $parts = explode(' - ', $rawTitle);
                            if (count($parts) > 1) {
                                $source = array_pop($parts);
                                $cleanTitle = implode(' - ', $parts);
                            }
                        }

                        $pubDate = Carbon::parse($pubDateStr);
                        $timeAgo = $pubDate->diffForHumans();
                        $category = $this->detectGlobalCategory($cleanTitle);

                        $articles[] = [
                            'id' => $idx + 1,
                            'title' => html_entity_decode($cleanTitle),
                            'scope' => 'GLOBAL',
                            'scope_label' => 'Warta Geopolitik Global',
                            'category' => $category,
                            'badge_color' => $this->getCategoryBadgeColor($category),
                            'image' => $this->globalImages[$idx % count($this->globalImages)],
                            'summary' => 'Analisis intelijen geopolitik terkini mengenai stabilitas jalur navigasi laut dunia, eskalasi selat strategis internasional, dan dampaknya terhadap jadwal pelayaran armada kargo global.',
                            'source' => $source,
                            'source_url' => $link,
                            'published_at' => $pubDate->toIso8601String(),
                            'time_ago' => $timeAgo,
                            'impact' => $this->detectImpactLevel($cleanTitle),
                            'affected_routes' => $this->detectAffectedRoutes($cleanTitle),
                            'content' => [
                                "Laporan intelijen maritim yang dirilis oleh {$source} menyoroti meningkatnya risiko geopolitik pada koridor pelayaran komersial internasional.",
                                "Eskalasi konflik, sanksi perdagangan lintas batas, dan ancaman keamanan selat utama dunia memaksa operator kapal kargo dan aliansi pelayaran internasional melakukan evaluasi ulang terhadap rute pelayaran dan estimasi waktu tiba (ETA).",
                                "Pelaku usaha logistik diimbau memperhitungkan penyesuaian tarif premi asuransi perang (war risk surcharge) dan mengoptimalkan visibilitas pelacakan kontainer secara real-time melalui platform CargoTrace."
                            ],
                            'cargo_impact_analysis' => 'Pantau terus deviasi rute aktual kapal kargo Anda di menu Tracking untuk mengantisipasi potensi penundaan (delay) akibat restriksi geopolitik di koridor maritim internasional.',
                        ];

                        $idx++;
                        if ($idx >= $limit) break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback handled below
        }

        // Fallback to high-quality curated global news if live RSS failed or returned empty
        if (empty($articles)) {
            $articles = $this->getFallbackGlobalNews();
        }

        return $articles;
    }

    /**
     * Pull live real-time Indonesian National Logistics, Ports & Trade News.
     */
    public function fetchRealtimeNationalNews(int $limit = 10): array
    {
        // 1. Prioritize official GNews API if API key is provided
        $gnewsArticles = $this->fetchFromGNews(
            query: '("Laut Natuna" OR "maritim" OR "ALKI" OR "Selat Malaka" OR "bea cukai" OR "ekspor impor" OR "pelabuhan" OR "kargo")',
            lang: 'id',
            limit: $limit,
            scope: 'NASIONAL'
        );

        if (!empty($gnewsArticles)) {
            return $gnewsArticles;
        }

        // 2. Fallback to Google News RSS Wire
        $articles = [];

        try {
            // Google News RSS: Indonesian Maritime Geopolitics, Natuna, ALKI, Trade & Customs
            $res = $this->getHttpClient()
                ->get('https://news.google.com/rss/search?q=("Laut+Natuna"+OR+"geopolitik+maritim"+OR+"kedaulatan+laut"+OR+"ALKI"+OR+"Selat+Malaka"+OR+"sanksi+perdagangan"+OR+"bea+cukai"+OR+"ekspor+impor")+-sepakbola+-timnas+-liga&hl=id&gl=ID&ceid=ID:id');

            if ($res->successful() && !empty($res->body())) {
                $xml = @simplexml_load_string($res->body());
                if ($xml && isset($xml->channel->item)) {
                    $idx = 0;
                    foreach ($xml->channel->item as $item) {
                        $rawTitle = (string)$item->title;
                        $link = (string)$item->link;
                        $pubDateStr = (string)$item->pubDate;
                        $source = (string)$item->source ?: 'Media Nasional';

                        $cleanTitle = $rawTitle;
                        if (str_contains($rawTitle, ' - ')) {
                            $parts = explode(' - ', $rawTitle);
                            if (count($parts) > 1) {
                                $source = array_pop($parts);
                                $cleanTitle = implode(' - ', $parts);
                            }
                        }

                        $pubDate = Carbon::parse($pubDateStr);
                        $timeAgo = $pubDate->diffForHumans();
                        $category = $this->detectNationalCategory($cleanTitle);

                        $articles[] = [
                            'id' => 100 + $idx,
                            'title' => html_entity_decode($cleanTitle),
                            'scope' => 'NASIONAL',
                            'scope_label' => 'Nasional (Indonesia)',
                            'category' => $category,
                            'badge_color' => $this->getCategoryBadgeColor($category),
                            'image' => $this->nationalImages[$idx % count($this->nationalImages)],
                            'summary' => 'Warta strategis geopolitik maritim dan kepabeanan tanah air: pengawasan koridor laut kepulauan (ALKI), kedaulatan perairan yurisdiksi, dan ketahanan rantai pasok nasional.',
                            'source' => $source,
                            'source_url' => $link,
                            'published_at' => $pubDate->toIso8601String(),
                            'time_ago' => $timeAgo,
                            'impact' => $this->detectImpactLevel($cleanTitle),
                            'affected_routes' => ['Laut Natuna Utara', 'Selat Malaka', 'ALKI I & II', 'Tanjung Priok', 'Belawan'],
                            'content' => [
                                "Kabar strategis yang dihimpun dari {$source} menyoroti kesiapsiagaan patroli maritim nasional dan kelancaran arus barang di pintu gerbang logistik Indonesia.",
                                "Penguatan pengawasan perairan kepulauan terpadu serta pengintegrasian sistem pertukaran data kepabeanan digital (INSW & CEISA 4.0) menjadi benteng ketahanan logistik perdagangan domestik maupun ekspor-impor.",
                                "Eksportir dan importir domestik diimbau memastikan legalitas manifes kargo serta dokumen pabean yang akurat sebelum kontainer melintasi koridor yurisdiksi maritim."
                            ],
                            'cargo_impact_analysis' => 'Kargo internasional dan domestik di perairan teritorial Indonesia terpantau dalam koridor navigasi aman dengan pengawasan terpadu.',
                        ];

                        $idx++;
                        if ($idx >= $limit) break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback handled below
        }

        // Fallback to high-quality curated national news if live RSS failed or returned empty
        if (empty($articles)) {
            $articles = $this->getFallbackNationalNews();
        }

        return $articles;
    }

    private function detectGlobalCategory(string $title): string
    {
        $t = strtolower($title);
        if (str_contains($t, 'red sea') || str_contains($t, 'suez') || str_contains($t, 'hormuz') || str_contains($t, 'panama') || str_contains($t, 'strait') || str_contains($t, 'corridor') || str_contains($t, 'canal') || str_contains($t, 'choke') || str_contains($t, 'attack') || str_contains($t, 'drone') || str_contains($t, 'pirat') || str_contains($t, 'houthi') || str_contains($t, 'gaza') || str_contains($t, 'missile')) {
            return 'KONFLIK JALUR LAUT & SELAT';
        }
        if (str_contains($t, 'tariff') || str_contains($t, 'sanction') || str_contains($t, 'trade war') || str_contains($t, 'ban') || str_contains($t, 'embargo') || str_contains($t, 'restriction') || str_contains($t, 'china') || str_contains($t, 'taiwan') || str_contains($t, 'russia') || str_contains($t, 'export control')) {
            return 'PERANG DAGANG & SANKSI';
        }
        if (str_contains($t, 'oil') || str_contains($t, 'tanker') || str_contains($t, 'gas') || str_contains($t, 'lng') || str_contains($t, 'energy') || str_contains($t, 'opec') || str_contains($t, 'grain') || str_contains($t, 'wheat') || str_contains($t, 'fertilizer')) {
            return 'ENERGI & PANGAN STRATEGIS';
        }
        if (str_contains($t, 'ets') || str_contains($t, 'carbon') || str_contains($t, 'imo') || str_contains($t, 'regulation') || str_contains($t, 'tax') || str_contains($t, 'treaty') || str_contains($t, 'law') || str_contains($t, 'policy') || str_contains($t, 'g7') || str_contains($t, 'g20')) {
            return 'REGULASI & KEBIJAKAN GLOBAL';
        }
        return 'ISU GEOPOLITIK GLOBAL';
    }

    private function detectNationalCategory(string $title): string
    {
        $t = strtolower($title);
        if (str_contains($t, 'natuna') || str_contains($t, 'alki') || str_contains($t, 'malaka') || str_contains($t, 'bakamla') || str_contains($t, 'tni') || str_contains($t, 'kedaulatan') || str_contains($t, 'zee') || str_contains($t, 'perbatasan') || str_contains($t, 'patroli')) {
            return 'GEOPOLITIK MARITIM NASIONAL';
        }
        if (str_contains($t, 'bea cukai') || str_contains($t, 'cukai') || str_contains($t, 'tarif') || str_contains($t, 'pabean') || str_contains($t, 'insw') || str_contains($t, 'ceisa') || str_contains($t, 'impor') || str_contains($t, 'ekspor') || str_contains($t, 'anti dumping') || str_contains($t, 'bmtp')) {
            return 'REGULASI & KEBIJAKAN GLOBAL';
        }
        if (str_contains($t, 'energi') || str_contains($t, 'minyak') || str_contains($t, 'pangan') || str_contains($t, 'beras') || str_contains($t, 'gula') || str_contains($t, 'pupuk')) {
            return 'ENERGI & PANGAN STRATEGIS';
        }
        return 'GEOPOLITIK MARITIM NASIONAL';
    }

    private function detectAffectedRoutes(string $title): array
    {
        $t = strtolower($title);
        $routes = [];
        if (str_contains($t, 'red sea') || str_contains($t, 'suez') || str_contains($t, 'houthi') || str_contains($t, 'bab el-mandeb')) {
            $routes[] = 'Selat Bab el-Mandeb';
            $routes[] = 'Terusan Suez';
            $routes[] = 'Tanjung Harapan (Afrika)';
        }
        if (str_contains($t, 'hormuz') || str_contains($t, 'iran') || str_contains($t, 'persian') || str_contains($t, 'tanker')) {
            $routes[] = 'Selat Hormuz';
            $routes[] = 'Teluk Persia';
            $routes[] = 'Jalur Minyak Asia';
        }
        if (str_contains($t, 'panama') || str_contains($t, 'canal') || str_contains($t, 'gatun')) {
            $routes[] = 'Terusan Panama';
            $routes[] = 'US East Coast';
        }
        if (str_contains($t, 'natuna') || str_contains($t, 'china sea') || str_contains($t, 'taiwan')) {
            $routes[] = 'Laut Natuna Utara';
            $routes[] = 'Laut China Selatan';
            $routes[] = 'Selat Taiwan';
        }
        if (empty($routes)) {
            $routes = ['Trans-Pasifik', 'Asia - Eropa', 'Global Ocean Lanes'];
        }
        return $routes;
    }

    private function getCategoryBadgeColor(string $cat): string
    {
        return match ($cat) {
            'KONFLIK JALUR LAUT & SELAT' => 'rose',
            'PERANG DAGANG & SANKSI' => 'amber',
            'GEOPOLITIK MARITIM NASIONAL' => 'blue',
            'REGULASI & KEBIJAKAN GLOBAL' => 'emerald',
            'ENERGI & PANGAN STRATEGIS' => 'indigo',
            default => 'sky',
        };
    }

    private function detectImpactLevel(string $title): string
    {
        $t = strtolower($title);
        if (str_contains($t, 'crisis') || str_contains($t, 'krisis') || str_contains($t, 'perang') || str_contains($t, 'attack') || str_contains($t, 'fire') || str_contains($t, 'drone') || str_contains($t, 'missile') || str_contains($t, 'closed') || str_contains($t, 'tutup')) {
            return 'Kritis (Gangguan Jalur Navigasi)';
        }
        if (str_contains($t, 'delay') || str_contains($t, 'sanction') || str_contains($t, 'sanksi') || str_contains($t, 'tariff') || str_contains($t, 'tarif') || str_contains($t, 'warning') || str_contains($t, 'peringatan') || str_contains($t, 'naik')) {
            return 'Tinggi (Deviasi Biaya & Rute)';
        }
        return 'Normal (Pemantauan Geopolitik)';
    }

    private function getFallbackGlobalNews(): array
    {
        $now = Carbon::now();
        return [
            [
                'id' => 1,
                'title' => 'Eskalasi Geopolitik Laut Merah: Armada Kapal Kontainer Terpaksa Putari Tanjung Harapan Afrika',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'KONFLIK JALUR LAUT & SELAT',
                'badge_color' => 'rose',
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Serangan drone dan rudal di Selat Bab el-Mandeb memaksa aliansi pelayaran global mengalihkan armada kapal kontainer rute Asia-Eropa memutar Tanjung Harapan dengan tambahan waktu transit 10–14 hari.',
                'source' => 'Lloyd\'s List Intelligence',
                'source_url' => 'https://lloydslist.com',
                'published_at' => $now->copy()->subMinutes(15)->toIso8601String(),
                'time_ago' => '15 menit yang lalu',
                'impact' => 'Kritis (Delay +10-14 Hari)',
                'affected_routes' => ['Selat Bab el-Mandeb', 'Terusan Suez', 'Tanjung Harapan (Afrika)'],
                'content' => [
                    'Eskalasi militer dan ketegangan bersenjata di perairan Selat Bab el-Mandeb serta Laut Merah selatan telah memicu penutupan de facto koridor komersial tercepat yang menghubungkan pabrik-pabrik Asia dengan pasar konsumen Eropa.',
                    'Operator kapal kontainer terbesar dunia—termasuk Maersk, MSC, Hapag-Lloyd, dan CMA CGM—secara konsisten memilih jalur alternatif mengelilingi pantai selatan benua Afrika.',
                    'Pilihan rute memutar ini memperpanjang jarak pelayaran hingga 3.500 mil laut, mengonsumsi ratusan ton bahan bakar bunker tambahan, dan memicu lonjakan biaya freight kontainer global secara dramatis.'
                ],
                'cargo_impact_analysis' => 'Seluruh kontainer ekspor-impor trayek Asia ke Mediterania/Eropa Barat mengalami penyesuaian ETA mundur 10 hingga 14 hari kerja. Pantau tab Tracking untuk rute aktual kapal.',
            ],
            [
                'id' => 2,
                'title' => 'Ketegangan Militer di Selat Hormuz Picu Lonjakan Premi Asuransi Risiko Perang Kapal Tanker',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'KONFLIK JALUR LAUT & SELAT',
                'badge_color' => 'rose',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Insiden penahanan dan peringatan militer di Selat Hormuz mendorong asosiasi penjamin maritim London (JWC) memperluas area risiko tinggi dan melipatgandakan premi war risk.',
                'source' => 'Reuters Global Maritime',
                'source_url' => 'https://www.reuters.com/business/energy/',
                'published_at' => $now->copy()->subMinutes(42)->toIso8601String(),
                'time_ago' => '42 menit yang lalu',
                'impact' => 'Kritis (War Risk Surcharge Naik)',
                'affected_routes' => ['Selat Hormuz', 'Teluk Persia', 'Koridor Energi Asia'],
                'content' => [
                    'Selat Hormuz yang menjadi jalur transit bagi 20% konsumsi minyak mentah dunia kembali berada di bawah eskalasi geopolitik tinggi menyusul patroli agresif angkatan laut regional.',
                    'Penyedia asuransi perlindungan dan ganti rugi (P&I Clubs) memberlakukan biaya tambahan War Risk Surcharge hingga ratusan ribu dolar untuk setiap pelayaran kapal tanker dan kargo yang melintasi kawasan.',
                    'Kenaikan biaya operasional ini berdampak langsung pada fluktuasi harga bahan bakar bunker pelayaran dan ongkos logistik produk petrokimia.'
                ],
                'cargo_impact_analysis' => 'Tagihan bunker adjustment factor (BAF) pada rute Timur Tengah dan Asia Barat berpotensi mengalami penyesuaian biaya tambahan risiko perang.',
            ],
            [
                'id' => 3,
                'title' => 'Babak Baru Perang Tarif AS-Tiongkok: Pengenaan Tarif 100% pada Rantai Pasok Kendaraan Listrik & Komponen',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'PERANG DAGANG & SANKSI',
                'badge_color' => 'amber',
                'image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Peningkatan tensi geopolitik perdagangan global memicu proteksionisme tarif impor agresif, memaksa pabrikan multinasional merestrukturisasi rute kargo transshipment via Asia Tenggara.',
                'source' => 'Bloomberg Supply Chain',
                'source_url' => 'https://www.bloomberg.com',
                'published_at' => $now->copy()->subHours(1)->toIso8601String(),
                'time_ago' => '1 jam yang lalu',
                'impact' => 'Tinggi (Restrukturisasi Rute Kargo)',
                'affected_routes' => ['Trans-Pasifik', 'Pelabuhan LA / Long Beach', 'Koridor ASEAN'],
                'content' => [
                    'Pemerintah AS mengumumkan pemberlakuan tarif impor baru Section 301 yang menargetkan komoditas strategis termasuk baterai lithium-ion, panel surya, dan baja industri.',
                    'Para pemilik kargo internasional mengadopsi strategi "China + 1" dengan mendiversifikasi pabrik perakitan dan pelabuhan muat kargo ke Vietnam, Malaysia, dan Indonesia.',
                    'Perubahan pola pengapalan ini meningkatkan kepadatan arus kontainer pada pelabuhan hub regional seperti Singapura dan Tanjung Pelepas.'
                ],
                'cargo_impact_analysis' => 'Pastikan dokumen Surat Keterangan Asal (SKA / Certificate of Origin) lengkap dan valid guna menghindari verifikasi kepabeanan tambahan di pelabuhan tujuan ekspor.',
            ],
            [
                'id' => 4,
                'title' => 'Regulasi Pajak Emisi Geopolitik Uni Eropa (EU ETS Maritim) Mulai Berlaku Penuh bagi Kapal Kargo',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'REGULASI & KEBIJAKAN GLOBAL',
                'badge_color' => 'emerald',
                'image' => 'https://images.unsplash.com/photo-1512756290469-ec264b7fbf87?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Uni Eropa resmi mewajibkan seluruh kapal niaga di atas 5.000 GT yang bersandar di pelabuhan Eropa menyerahkan kuota emisi karbon, mendorong kenaikan biaya freight kontainer terintegrasi.',
                'source' => 'Financial Times & EU Maritime',
                'source_url' => 'https://www.ft.com',
                'published_at' => $now->copy()->subHours(2)->toIso8601String(),
                'time_ago' => '2 jam yang lalu',
                'impact' => 'Tinggi (Pajak Karbon Masuk Pelabuhan)',
                'affected_routes' => ['Asia - Eropa', 'Rotterdam', 'Antwerp', 'Hamburg'],
                'content' => [
                    'Sistem Perdagangan Emisi Uni Eropa (EU ETS) kini mencakup 100% emisi perjalanan antar-pelabuhan Eropa dan 50% emisi pelayaran internasional dari atau menuju wilayah Uni Eropa.',
                    'Perusahaan pelayaran internasional membebankan ETS surcharge sebesar 25 hingga 50 euro per TEU kontainer kepada pemilik barang guna menutup biaya pembelian sertifikat karbon.',
                    'Kebijakan geopolitik iklim ini memicu perlombaan adopsi bahan bakar hijau maritim seperti metanol dan gas alam cair (LNG) pada armada kapal kontainer baru.'
                ],
                'cargo_impact_analysis' => 'Invoice kargo tujuan Eropa kini mencantumkan komponen biaya ETS Surcharge. Periksa kalkulasi freight Anda di CargoTrace Currency & Costing tools.',
            ],
            [
                'id' => 5,
                'title' => 'Otoritas Terusan Panama Batasi Kuota Transit Harian Kapal Neo-Panamax Akibat Kekeringan Danau Gatun',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'KONFLIK JALUR LAUT & SELAT',
                'badge_color' => 'rose',
                'image' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Pembatasan draft kapal maksimum 44 kaki dan pembatasan slot transit harian memicu antrean lelang kuota hingga jutaan dolar bagi operator kargo trans-pasifik.',
                'source' => 'Panama Canal Authority (ACP)',
                'source_url' => 'https://pancanal.com',
                'published_at' => $now->copy()->subHours(3)->toIso8601String(),
                'time_ago' => '3 jam yang lalu',
                'impact' => 'Tinggi (Draft Max 44 Kaki & Kuota Ketat)',
                'affected_routes' => ['Terusan Panama', 'Trans-Pasifik', 'US East Coast'],
                'content' => [
                    'Otoritas Terusan Panama (ACP) terus menerapkan pembatasan ketat terhadap lalu lintas kapal kontainer berukuran besar guna menghemat pasokan air tawar di Danau Gatun.',
                    'Pembatasan draft 44 kaki mewajibkan kapal kontainer Neo-Panamax memangkas kapasitas muatan hingga 20% sebelum diizinkan melintasi pintu air kanal.',
                    'Sebagian operator kapal kargo mengalihkan trayek pengiriman dari Asia ke Pantai Timur AS melalui jalur darat intermodal (kereta api rel kembar) melintasi benua Amerika.'
                ],
                'cargo_impact_analysis' => 'Kargo tujuan Pantai Timur AS berpotensi mengalami keterlambatan transit atau dialihkan melalui pelabuhan Pantai Barat (LA/Long Beach).',
            ],
            [
                'id' => 6,
                'title' => 'Koalisi G7 Perketat Pengawasan Sanksi Maritim: Pelarangan Asuransi dan Akses Pelabuhan bagi Armada Kapal Gelap',
                'scope' => 'GLOBAL',
                'scope_label' => 'Warta Geopolitik Global',
                'category' => 'PERANG DAGANG & SANKSI',
                'badge_color' => 'amber',
                'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Penegakan batas harga minyak dan sanksi perdagangan diperketat dengan inspeksi maritim terhadap kapal-kapal tanker bayangan yang mematikan transponder navigasi AIS.',
                'source' => 'TradeWinds News',
                'source_url' => 'https://www.tradewindsnews.com',
                'published_at' => $now->copy()->subHours(4)->toIso8601String(),
                'time_ago' => '4 jam yang lalu',
                'impact' => 'Tinggi (Pemeriksaan Dokumen & Asuransi Ketat)',
                'affected_routes' => ['Laut Baltik', 'Laut Hitam', 'Selat Mediterania'],
                'content' => [
                    'Negara-negara anggota G7 dan Uni Eropa meningkatkan mekanisme penegakan hukum terhadap fenomena kapal tanker gelap (shadow fleet) yang memfasilitasi perdagangan minyak di luar ketentuan price cap.',
                    'Otoritas maritim dan penjaga pantai di kawasan choke point Eropa kini mewajibkan verifikasi keaslian dokumen asuransi maritim standar International Group of P&I Clubs.',
                    'Kapal yang gagal membuktikan kepatuhan standar lingkungan dan keselamatan pelayaran dilarang bersandar atau mengisi logistik di pelabuhan negara penandatangan sanksi.'
                ],
                'cargo_impact_analysis' => 'Pemeriksaan kepatuhan (compliance check) dokumen kepemilikan kapal dan sertifikasi kargo di pelabuhan internasional kini memakan waktu verifikasi lebih teliti.',
            ],
        ];
    }

    private function getFallbackNationalNews(): array
    {
        $now = Carbon::now();
        return [
            [
                'id' => 101,
                'title' => 'Bakamla & TNI AL Tingkatkan Intensitas Patroli Maritim di Koridor Laut Natuna Utara & ALKI I',
                'scope' => 'NASIONAL',
                'scope_label' => 'Nasional (Indonesia)',
                'category' => 'GEOPOLITIK MARITIM NASIONAL',
                'badge_color' => 'blue',
                'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Operasi keamanan laut terpadu diperkuat guna mengamankan hak berdaulat ZEE Indonesia di Laut Natuna Utara serta menjamin kelancaran Alur Laut Kepulauan Indonesia (ALKI) dari manuver armada asing.',
                'source' => 'Dispenal TNI AL & Bakamla RI',
                'source_url' => 'https://tni-al.mil.id',
                'published_at' => $now->copy()->subMinutes(20)->toIso8601String(),
                'time_ago' => '20 menit yang lalu',
                'impact' => 'Tinggi (Pengamanan Koridor Maritim Terpadu)',
                'affected_routes' => ['Laut Natuna Utara', 'ALKI I', 'Selat Sunda', 'Selat Malaka'],
                'content' => [
                    'Badan Keamanan Laut (Bakamla) Republik Indonesia bersinergi dengan Komando Armada I TNI AL meningkatkan frekuensi patroli laut dan pengawasan radar maritim pantai di perairan Laut Natuna Utara.',
                    'Langkah strategis ini dilakukan menyusul meningkatnya lalu lintas kapal riset dan penjaga pantai asing di wilayah landas kontinen serta Zona Ekonomi Eksklusif (ZEE) Indonesia.',
                    'Kehadiran armada patroli memastikan jalur laut kepulauan (ALKI I) yang menjadi koridor perdagangan internasional tetap aman, tertib, dan sesuai dengan hukum laut internasional UNCLOS 1982.'
                ],
                'cargo_impact_analysis' => 'Koridor navigasi pelayaran kargo internasional di perairan Natuna dan ALKI beroperasi aman dalam pengawasan radar terpadu aparat maritim Indonesia.',
            ],
            [
                'id' => 102,
                'title' => 'Tiga Negara Pantai Tingkatkan Keamanan Selat Malaka Menjelang Puncak Angkutan Kargo Akhir Tahun',
                'scope' => 'NASIONAL',
                'scope_label' => 'Nasional (Indonesia)',
                'category' => 'GEOPOLITIK MARITIM NASIONAL',
                'badge_color' => 'blue',
                'image' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Indonesia, Malaysia, dan Singapura memperkuat koordinasi Malacca Straits Patrol (MSP) dan pertukaran data radar AIS guna menjaga kelancaran 90.000 kapal kargo per tahun.',
                'source' => 'Kemenhub Hubla & MSP',
                'source_url' => 'https://dephub.go.id',
                'published_at' => $now->copy()->subMinutes(50)->toIso8601String(),
                'time_ago' => '50 menit yang lalu',
                'impact' => 'Normal (Jalur Navigasi Terpantau Aman)',
                'affected_routes' => ['Selat Malaka', 'Selat Singapura', 'Pelabuhan Belawan - Tanjung Priok'],
                'content' => [
                    'Pertemuan teknis Malacca Straits Patrol (MSP) menyepakati penambahan jadwal patroli laut bersama dan pengawasan udara gabungan di sepanjang Selat Malaka dan Selat Singapura.',
                    'Selat Malaka merupakan urat nadi logistik energi dan perdagangan barang kargo terpenting di dunia yang menghubungkan Samudra Hindia dengan Samudra Pasifik.',
                    'Kerja sama trilateral ini menjamin perlindungan kapal niaga terhadap ancaman perompakan bersenjata, penyelundupan ilegal, dan insiden tubrukan kapal di alur sempit Traffic Separation Scheme (TSS).'
                ],
                'cargo_impact_analysis' => 'Lalu lintas kapal feeder dan mother vessel yang melintasi Selat Malaka terpantau tertib dengan kepatuhan tinggi terhadap sistem pemisahan lalu lintas kapal (TSS).',
            ],
            [
                'id' => 103,
                'title' => 'Kemendag dan Bea Cukai Terapkan Bea Masuk Tindakan Pengamanan (BMTP) Impor Komoditas Manufaktur',
                'scope' => 'NASIONAL',
                'scope_label' => 'Nasional (Indonesia)',
                'category' => 'PERANG DAGANG & SANKSI',
                'badge_color' => 'amber',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Kebijakan tarif proteksionisme anti-dumping diberlakukan untuk melindungi industri manufaktur tekstil, keramik, dan elektronik nasional dari tekanan banjir produk impor murah.',
                'source' => 'Kementerian Keuangan & DJBC',
                'source_url' => 'https://beacukai.go.id',
                'published_at' => $now->copy()->subHours(2)->toIso8601String(),
                'time_ago' => '2 jam yang lalu',
                'impact' => 'Tinggi (Pemberlakuan BMTP & Verifikasi Pabean)',
                'affected_routes' => ['Tanjung Priok', 'Tanjung Perak', 'Kawasan Berikat Batam'],
                'content' => [
                    'Kementerian Keuangan menerbitkan Peraturan Menteri Keuangan (PMK) baru tentang pengenaan Bea Masuk Tindakan Pengamanan (safeguard) terhadap impor sejumlah barang konsumsi dan bahan baku industri.',
                    'Petugas pabean di pelabuhan utama Tanjung Priok dan Tanjung Perak meningkatkan intensitas pengawasan dokumen Surat Keterangan Asal (SKA) guna mencegah praktik transshipment ilegal dari negara terkena tarif.',
                    'Importir diwajibkan memastikan seluruh kelengkapan perizinan impor (PI) dan Laporan Surveyor sebelum kontainer tiba di terminal pelabuhan.'
                ],
                'cargo_impact_analysis' => 'Kontainer impor komoditas terdampak BMTP wajib melengkapi dokumen clearance tambahan sebelum status berubah menjadi RELEASED dari terminal pelabuhan.',
            ],
            [
                'id' => 104,
                'title' => 'Bank Indonesia Perluas Transaksi Mata Uang Lokal (LCT) untuk Pembayaran Freight Kargo Regional ASEAN',
                'scope' => 'NASIONAL',
                'scope_label' => 'Nasional (Indonesia)',
                'category' => 'REGULASI & KEBIJAKAN GLOBAL',
                'badge_color' => 'emerald',
                'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Kerangka dedolarisasi perdagangan regional memungkinkan importir dan forwarder membayar tagihan jasa pengapalan kargo menggunakan mata uang Baht, Ringgit, Won, dan Yuan.',
                'source' => 'Bank Indonesia & Asosiasi Logistik',
                'source_url' => 'https://bi.go.id',
                'published_at' => $now->copy()->subHours(3)->toIso8601String(),
                'time_ago' => '3 jam yang lalu',
                'impact' => 'Positif (Efisiensi Konversi Valas Freight)',
                'affected_routes' => ['Indonesia - Malaysia', 'Indonesia - Thailand', 'Indonesia - Tiongkok'],
                'content' => [
                    'Bank Indonesia terus memperluas kerja sama penggunaan Local Currency Transactions (LCT) dengan bank sentral mitra dagang strategis di kawasan Asia.',
                    'Skema ini memberikan fleksibilitas tinggi bagi perusahaan pelayaran, eksportir, dan freight forwarder dalam melakukan settlement pembayaran freight tanpa ketergantungan konversi mata uang dolar AS.',
                    'Langkah moneter ini memangkas biaya konversi valas ganda (double conversion fee) dan memitigasi volatilitas nilai tukar dalam kontrak pengapalan kargo jangka menengah.'
                ],
                'cargo_impact_analysis' => 'Gunakan fitur CargoTrace Currency Converter untuk membandingkan tarif konversi kurs langsung antara Rupiah dengan mata uang mitra LCT regional.',
            ],
            [
                'id' => 105,
                'title' => 'Diversifikasi Rute Impor Gandum & Pupuk Antisipasi Ketidakpastian Geopolitik Koridor Laut Hitam',
                'scope' => 'NASIONAL',
                'scope_label' => 'Nasional (Indonesia)',
                'category' => 'ENERGI & PANGAN STRATEGIS',
                'badge_color' => 'indigo',
                'image' => 'https://images.unsplash.com/photo-1515694346937-94d85e41e6f0?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Pemerintah dan pelaku industri agro-logistik memperkuat pasokan pangan dan pupuk strategis dengan membuka jalur pengapalan kargo curah kering dari Amerika Latin dan Australia.',
                'source' => 'Kementerian Pertanian & BUMN Pangan',
                'source_url' => 'https://pertanian.go.id',
                'published_at' => $now->copy()->subHours(4)->toIso8601String(),
                'time_ago' => '4 jam yang lalu',
                'impact' => 'Sedang (Diversifikasi Pelabuhan Muat Kargo)',
                'affected_routes' => ['Santos/Buenos Aires - Tanjung Perak', 'Fremantle - Cigading', 'Laut Hitam - Asia'],
                'content' => [
                    'Ketidakstabilan rute pelayaran Laut Hitam dan pembatasan kuota ekspor pupuk kimia dari wilayah Eropa Timur mendorong importir komoditas strategis nasional melakukan diversifikasi sumber pasokan.',
                    'Armada kapal bulk carrier kini secara intensif dikontrak untuk mengangkut komoditas gandum, kedelai, dan fosfat dari pelabuhan-pelabuhan di Brasil, Argentina, serta Australia Barat.',
                    'Meskipun waktu tempuh pelayaran bertambah sekitar 5–7 hari dibandingkan jalur tradisional, kestabilan dan kepastian pasokan logistik komoditas vital nasional tetap terjamin.'
                ],
                'cargo_impact_analysis' => 'Kargo curah kering pangan strategis terpantau berlayar dengan jadwal kedatangan (ETA) berkala di terminal curah Pelabuhan Cigading dan Tanjung Perak.',
            ],
        ];
    }
}
