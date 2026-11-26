<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class AiAnalysisService
{
    /**
     * Analyze a news article using Maritime AI Geopolitical Risk Intelligence.
     */
    public function analyzeArticle(array $data): array
    {
        $title = $data['title'] ?? 'Isu Geopolitik Rantai Pasok Global';
        $summary = $data['summary'] ?? '';
        $category = strtoupper(trim($data['category'] ?? 'ISU GEOPOLITIK GLOBAL'));
        $routes = $data['affected_routes'] ?? [];
        $source = $data['source'] ?? 'Intelijen Maritim';

        $text = strtolower($title . ' ' . $summary . ' ' . implode(' ', $routes));

        // Evaluate Risk Score & Level based on NLP keywords
        $riskScore = 55;
        $riskLevel = 'SEDANG';
        $delayEstimate = '1 - 3 Hari';
        $costImpact = '+5% - 8% Penyesuaian Biaya Operasional';
        $threatVector = 'Dinamika Regulasi & Lalu Lintas Pelabuhan';
        $primaryChokepoint = 'Koridor Perdagangan Terbuka';
        $recommendedBypass = 'Mempertahankan Rute Standar dengan Pemantauan Ketat';

        if (str_contains($text, 'red sea') || str_contains($text, 'laut merah') || str_contains($text, 'suez') || str_contains($text, 'bab el-mandeb') || str_contains($text, 'houthi')) {
            $riskScore = 92;
            $riskLevel = 'KRITIS';
            $delayEstimate = '10 - 14 Hari Kalender';
            $costImpact = '+25% - 35% (War Risk Surcharge + BAF)';
            $threatVector = 'Serangan Rudal & Drone Bersenjata di Jalur Navigasi Sempit';
            $primaryChokepoint = 'Selat Bab el-Mandeb & Terusan Suez';
            $recommendedBypass = 'Pengalihan Penuh Memutari Tanjung Harapan (Afrika Selatan)';
        } elseif (str_contains($text, 'hormuz') || str_contains($text, 'iran') || str_contains($text, 'persian') || str_contains($text, 'teluk persia')) {
            $riskScore = 88;
            $riskLevel = 'KRITIS';
            $delayEstimate = '5 - 8 Hari Kalender';
            $costImpact = '+30% Premi Asuransi Hull & Machinery / P&I';
            $threatVector = 'Ancaman Penutupan Jalur Ekspor Energi & Intersepsi Kapal';
            $primaryChokepoint = 'Selat Hormuz (Teluk Oman - Teluk Persia)';
            $recommendedBypass = 'Jalur Pipa Minyak Darat (East-West Pipeline Fujairah) & Konvoi Kapal';
        } elseif (str_contains($text, 'panama') || str_contains($text, 'gatun')) {
            $riskScore = 78;
            $riskLevel = 'TINGGI';
            $delayEstimate = '4 - 7 Hari Kalender (Antrean Slot Transit)';
            $costImpact = '+15% - 20% Panama Canal Fresh Water Surcharge';
            $threatVector = 'Restriksi Draft Kapal Maksimum (44 Kaki) & Lelang Kuota';
            $primaryChokepoint = 'Terusan Panama (Pintu Air Miraflores & Gatun)';
            $recommendedBypass = 'Jalur Darat Rel Ganda Antar-Samudra (US Intermodal Rail Landbridge)';
        } elseif (str_contains($text, 'natuna') || str_contains($text, 'alki') || str_contains($text, 'kedaulatan') || str_contains($text, 'zee')) {
            $riskScore = 68;
            $riskLevel = 'SEDANG - TINGGI';
            $delayEstimate = '12 - 24 Jam (Prosedur Verifikasi Radar & AIS)';
            $costImpact = 'Stabil (Pengetatan Biaya Administrasi Manifes)';
            $threatVector = 'Sengketa Klaim Yurisdiksi Laut & Peningkatan Kehadiran Militer Asing';
            $primaryChokepoint = 'Laut Natuna Utara & Koridor ALKI I';
            $recommendedBypass = 'Koridor ALKI II (Selat Lombok - Selat Makassar) sebagai Rute Cadangan';
        } elseif (str_contains($text, 'tarif') || str_contains($text, 'tariff') || str_contains($text, 'sanction') || str_contains($text, 'sanksi') || str_contains($text, 'perang dagang')) {
            $riskScore = 82;
            $riskLevel = 'TINGGI';
            $delayEstimate = '3 - 6 Hari (Pemeriksaan Dokumen Pabean SPJM)';
            $costImpact = '+10% - 25% Bea Masuk Tindakan Pengamanan & Verifikasi SKA';
            $threatVector = 'Proteksionisme Perdagangan & Pembatasan Komoditas Strategis';
            $primaryChokepoint = 'Gerbang Kepabeanan Pelabuhan Masuk Utama';
            $recommendedBypass = 'Strategi Diversifikasi Muatan "China + 1" via Kawasan Berikat ASEAN';
        } elseif (str_contains($text, 'ets') || str_contains($text, 'carbon') || str_contains($text, 'emisi')) {
            $riskScore = 64;
            $riskLevel = 'SEDANG';
            $delayEstimate = 'Tepat Waktu (Tidak Ada Deviasi Fisik)';
            $costImpact = '+€25 - €50 / TEU (Pungutan Kuota Emisi EU ETS)';
            $threatVector = 'Regulasi Dekarbonisasi Lintas Batas (Green Compliance)';
            $primaryChokepoint = 'Pelabuhan Tujuan Uni Eropa (Rotterdam, Hamburg, Antwerp)';
            $recommendedBypass = 'Konsolidasi Muatan pada Kapal Kontainer Dual-Fuel (LNG / Green Methanol)';
        }

        // Build dynamic AI recommendations
        $consigneeActions = [
            "Lakukan audit jadwal kedatangan (ETA) secara harian di CargoTrace dan komunikasikan potensi deviasi {$delayEstimate} kepada pelanggan akhir.",
            "Tingkatkan safety stock / buffer inventory di gudang tujuan minimal 15 hari untuk mengantisipasi ketidakteraturan jadwal pelayaran (schedule unreliability).",
            "Gunakan kalkulator kurs valas di menu CargoTrace Currency guna mengunci (hedging) nilai konversi USD/IDR dari lonjakan tarif freight tak terduga.",
            "Pastikan klausul kontrak Incoterms (CIF/FOB) melindungi posisi hukum Anda terkait pengenaan biaya tambahan sepihak (War Risk / ETS Surcharge)."
        ];

        $forwarderActions = [
            "Konfirmasi ketersediaan slot kapal pengumpan (feeder vessel) di pelabuhan transshipment utama guna mencegah kontainer menumpuk (dwell time tinggi).",
            "Tawarkan opsi rute alternatif kepada klien: {$recommendedBypass}.",
            "Verifikasi kelengkapan dokumen Surat Keterangan Asal (SKA) dan manifes pabean sebelum kontainer masuk proses gate-in di dermaga pelabuhan.",
            "Aktifkan notifikasi otomatis Exception Alert di sistem CargoTrace agar tim operasional menerima email instan saat kapal menyimpang dari rute normal."
        ];

        $geopoliticalSummary = "Analisis kecerdasan buatan CargoTrace AI mendeteksi indeks ancaman pada level {$riskLevel} (Skor {$riskScore}/100) terkait peristiwa: '{$title}'. " .
            "Faktor pemicu utama berkisar pada {$threatVector} yang berpotensi memicu deviasi rute rata-rata {$delayEstimate} dengan eskalasi beban ongkos kargo {$costImpact}. " .
            "Fasilitas pelayaran yang melintasi {$primaryChokepoint} diimbau menerapkan protokol navigasi siaga tinggi dan mempertimbangkan strategi pengalihan: {$recommendedBypass}.";

        return [
            'status' => 'success',
            'ai_engine' => 'CargoTrace Maritime Intelligence AI v2.5 (Neural Supply Chain Engine)',
            'timestamp' => Carbon::now()->toIso8601String(),
            'formatted_time' => Carbon::now()->isoFormat('D MMMM Y, HH:mm') . ' WIB',
            'article_title' => $title,
            'category' => $category,
            'source' => $source,
            'risk_metrics' => [
                'score' => $riskScore,
                'level' => $riskLevel,
                'color' => $this->getRiskBadgeColor($riskLevel),
                'chokepoint' => $primaryChokepoint,
                'threat_vector' => $threatVector,
            ],
            'operational_impact' => [
                'delay_estimate' => $delayEstimate,
                'cost_impact' => $costImpact,
                'recommended_bypass' => $recommendedBypass,
            ],
            'executive_summary' => $geopoliticalSummary,
            'affected_routes' => !empty($routes) ? $routes : [$primaryChokepoint, 'Koridor Trans-Pasifik', 'Asia-Eropa'],
            'action_plans' => [
                'for_consignee' => $consigneeActions,
                'for_forwarder' => $forwarderActions,
            ],
        ];
    }

    /**
     * Interactive question answering powered by CargoTrace Maritime AI.
     */
    public function askAssistant(string $query, ?array $articleContext = null): array
    {
        $q = strtolower(trim($query));
        $contextTitle = $articleContext['title'] ?? 'Dinamika Geopolitik Maritim';

        if (empty($q)) {
            $q = 'apa dampak isu ini terhadap pengiriman kargo saya?';
        }

        // Context-aware intelligent response generation
        if (str_contains($q, 'biaya') || str_contains($q, 'tarif') || str_contains($q, 'ongkos') || str_contains($q, 'cost') || str_contains($q, 'harga')) {
            $answer = "Berdasarkan evaluasi model biaya kargo CargoTrace AI, eskalasi geopolitik pada koridor ini memicu kenaikan biaya pengapalan rata-rata 15% hingga 35%. " .
                "Kenaikan ini terdiri dari: (1) War Risk Surcharge sebesar $400 - $800/TEU oleh konsorsium penjamin maritim London, " .
                "(2) Bunker Adjustment Factor (BAF) tambahan akibat konsumsi bahan bakar 3.500 mil laut ekstra jika memutari Afrika, dan " .
                "(3) Biaya penumpukan kontainer (demurrage/detention) di pelabuhan transit. " .
                "Rekomendasi: Kunci kontrak freight forwarder Anda dengan rate jangka menengah dan manfaatkan menu Currency di CargoTrace untuk memantau kurs valas.";
            $category = 'ANALISIS BIAYA & FREIGHT FOREX';
        } elseif (str_contains($q, 'rute') || str_contains($q, 'jalur') || str_contains($q, 'alternatif') || str_contains($q, 'route') || str_contains($q, 'bypass')) {
            $answer = "CargoTrace AI merekomendasikan opsi rute mitigasi berikut: " .
                "1. Trayek Asia - Eropa: Hindari Selat Bab el-Mandeb / Terusan Suez, gunakan rute memutari Tanjung Harapan (Afrika Selatan) dengan penambahan transit time 10-14 hari namun dengan jaminan keselamatan muatan 100%. " .
                "2. Jalur Domestik / Regional RI: Jika koridor Natuna Utara mengalami ketegangan militer, gunakan Alur Laut Kepulauan Indonesia (ALKI) II via Selat Lombok - Selat Makassar. " .
                "3. Kargo Tujuan Pantai Timur AS: Manfaatkan jalur intermodal darat via kereta api dari Pelabuhan Los Angeles/Long Beach alih-alih mengantre di Terusan Panama.";
            $category = 'NAVIGASI & KORIDOR STRATEGIS';
        } elseif (str_contains($q, 'delay') || str_contains($q, 'keterlambatan') || str_contains($q, 'waktu') || str_contains($q, 'eta') || str_contains($q, 'hari')) {
            $answer = "Estimasi dampak deviasi jadwal (ETA Drift) untuk kontainer yang terdampak peristiwa '{$contextTitle}' diperkirakan berkisar antara 4 hingga 14 hari kalender. " .
                "Faktor keterlambatan utama berasal dari antrean inspeksi keselamatan maritim, penurunan kecepatan kapal saat melewati zona peringatan, dan waktu tempuh rute memutar. " .
                "Saran taktis: Selalu periksa tab Tracking di CargoTrace secara berkala untuk memantau koordinat GPS aktual kapal dan notifikasi exception otomatis.";
            $category = 'ESTIMASI WAKTU TIBA (ETA DRIFT)';
        } elseif (str_contains($q, 'dokumen') || str_contains($q, 'bea cukai') || str_contains($q, 'customs') || str_contains($q, 'insw') || str_contains($q, 'ceisa')) {
            $answer = "Menghadapi pengetatan geopolitik dan instrumen proteksionisme, dokumen kepabeanan yang wajib disiapkan tanpa cela meliputi: " .
                "(1) Surat Keterangan Asal (Certificate of Origin / SKA Formulir D/AK/E) asli guna menghindari tarif anti-dumping BMTP, " .
                "(2) Manifes kargo elektronik yang tersinkronisasi ke portal INSW / CEISA 4.0, dan " .
                "(3) Polis asuransi maritim komprehensif (Institute Cargo Clauses A) dengan klausul Institute War and Strikes Clauses. " .
                "Kekurangan satu dokumen dapat menyebabkan kontainer Anda dialihkan ke Jalur Merah SPJM dengan dwell time tambahan 5-7 hari.";
            $category = 'KEPATUHAN KEPABEANAN & DOKUMEN';
        } else {
            $answer = "CargoTrace AI Geopolitical Assistant telah menganalisis pertanyaan Anda terkait '{$contextTitle}'. " .
                "Secara keseluruhan, situasi geopolitik saat ini memerlukan pendekatan manajemen risiko proaktif: " .
                "(1) Validasi status kontainer Anda secara real-time di CargoTrace Tracking, " .
                "(2) Persiapkan rencana kontinjensi pengalihan rute alternatif untuk komoditas bernilai tinggi, " .
                "(3) Perluas koordinasi dengan carrier dan freight forwarder sebelum kapal memasuki perairan choke point strategis. " .
                "Sistem kami terus memantau siaran telemetri maritim dan akan memberikan peringatan dini bila ada deviasi lebih lanjut.";
            $category = 'INTELIJEN MARITIM TERPADU';
        }

        return [
            'status' => 'success',
            'ai_engine' => 'CargoTrace Maritime AI Assistant',
            'timestamp' => Carbon::now()->toIso8601String(),
            'query' => $query,
            'topic_category' => $category,
            'response' => $answer,
            'suggested_questions' => [
                'Berapa perkiraan tambahan biaya freight per kontainer?',
                'Apa rute alternatif terbaik yang direkomendasikan AI?',
                'Bagaimana dokumen pabean yang aman untuk komoditas ini?',
                'Berapa lama estimasi delay pengiriman ke Eropa/AS?'
            ]
        ];
    }

    /**
     * AI Exception Resolution Copilot: generates technical root causes,
     * mitigation SOP for operators, and courtesy customer communication drafts.
     */
    public function analyzeException(array $data): array
    {
        $type = strtoupper(trim($data['type'] ?? 'CUSTOMS_HOLD'));
        $severity = strtoupper(trim($data['severity'] ?? 'MEDIUM'));
        $description = $data['description'] ?? '';
        $shipmentNumber = $data['shipment_number'] ?? 'N/A';
        $location = $data['location_name'] ?? 'Pelabuhan Transit';
        $cargoType = $data['cargo_type'] ?? 'General Cargo';

        switch ($type) {
            case 'CUSTOMS_HOLD':
                $rootCause = "Ketidaksesuaian kode HS (Harmonized System) atau disparitas nilai pabean (Customs Valuation) pada dokumen manifes elektronik terhadap komoditas {$cargoType}.";
                $resolutionEta = '2 - 4 Hari Kerja';
                $demurrageRisk = 'Tinggi (Berlaku penalti demurrage lapangan penumpukan setelah masa bebas 3 hari)';
                $mitigationSop = [
                    'Unggah dokumen pendukung commercial invoice, packing list, dan Certificate of Origin (SKA) final ke portal INSW/CEISA.',
                    'Instruksikan broker/forwarder untuk mengajukan Surat Permohonan Pembetulan Manifes (Redress Manifest).',
                    'Daftarkan jadwal inspeksi fisik terpadu (Joint Customs Inspection) pada jalur pemeriksaan bea cukai.'
                ];
                $customerDraft = "Yth. Pelanggan, pengiriman Anda (#{$shipmentNumber}) saat ini sedang menjalani proses verifikasi pabean berkala di {$location}. Tim kepatuhan logistik kami sedang berkoordinasi langsung dengan otoritas pabean untuk mempercepat proses pelepasan kontainer. Estimasi penyelesaian adalah {$resolutionEta}. Kami akan segera mengabari Anda setelah status pabean dinyatakan Clean & Clear.";
                $prevention = 'Pastikan pre-clearance dokumen kepabeanan dilakukan minimal 48 jam sebelum kapal tiba (Notice of Arrival).';
                break;

            case 'WEATHER_DELAY':
                $rootCause = "Kondisi badai maritim ekstrem, gelombang tinggi (>3.5m), atau angin kencang di perairan {$location} yang memaksa nakhoda melakukan slow steaming demi keselamatan muatan {$cargoType}.";
                $resolutionEta = '12 - 36 Jam (Menunggu perbaikan jendela cuaca maritim)';
                $demurrageRisk = 'Rendah (Berlaku klausul maritim Force Majeure internasional)';
                $mitigationSop = [
                    'Pantau telemetri kecepatan angin dan tinggi gelombang secara live melalui satelit AIS di menu Tracking.',
                    'Sinkronisasikan deviasi waktu (ETA drift) ke pelabuhan tujuan agar slot bersandar terminal disesuaikan.',
                    'Periksa kestabilan suhu dan pasokan daya genset cadangan untuk kontainer berpendingin (reefer).'
                ];
                $customerDraft = "Yth. Pelanggan, demi keselamatan awak kapal dan muatan berharga Anda (#{$shipmentNumber}), nakhoda kapal melakukan navigasi hati-hati akibat kondisi cuaca di sekitar {$location}. Kapal dan muatan berada dalam kondisi aman dan rute terus dipantau secara real-time via sistem telemetri CargoTrace.";
                $prevention = 'Gunakan prakiraan cuaca prediktif rute laut Open-Meteo pada perencanaan keberangkatan musim monsun.';
                break;

            case 'PORT_CONGESTION':
                $rootCause = "Tingginya utilisasi lapangan penumpukan terminal peti kemas (>85% Yard Occupancy) di {$location}, memicu antrean waktu tunggu bersandar dermaga (vessel waiting time).";
                $resolutionEta = '2 - 5 Hari Kalender';
                $demurrageRisk = 'Sedang (Potensi Port Congestion Surcharge)';
                $mitigationSop = [
                    'Koordinasikan dengan terminal operator pelabuhan untuk mengamankan jendela bersandar (berthing window) darurat.',
                    'Siapkan opsi pemindahan kontainer ke lapangan penyangga (satellite dry port / buffer yard).',
                    'Siapkan armada truk kontainer (drayage) agar segera melakukan penarikan muatan setelah kontainer turun dari gantry crane.'
                ];
                $customerDraft = "Yth. Pelanggan, kapal pengangkut kargo Anda (#{$shipmentNumber}) telah tiba di area labuh {$location} dan sedang mengantre slot bersandar terminal peti kemas. Muatan tersimpan aman dan proses bongkar akan segera diprioritaskan.";
                $prevention = 'Pilih rute pelabuhan alternatif (feeder secondary hub) pada masa puncak musim pengiriman (peak season).';
                break;

            case 'DAMAGED':
                $rootCause = "Terdeteksi anomali integritas fisik dinding kontainer atau kerusakan segel saat penanganan transfer muatan (lift on/lift off) di {$location}.";
                $resolutionEta = '1 - 2 Hari Kerja';
                $demurrageRisk = 'Sangat Tinggi (Risiko klaim kompensasi asuransi)';
                $mitigationSop = [
                    'Lakukan dokumentasi fotografi beresolusi tinggi terhadap nomor segel dan bagian fisik kontainer yang terdampak.',
                    'Terbitkan Berita Acara Kerusakan resmi (Joint Survey Report / Damage Notice) bersama pihak carrier.',
                    'Ajukan notifikasi klaim maritim ke perusahaan asuransi kargo (Institute Cargo Clauses A).'
                ];
                $customerDraft = "Yth. Pelanggan, petugas inspeksi kami di {$location} mendeteksi anomali pada penanganan fisik pengiriman #{$shipmentNumber}. Tim teknis telah mengisolasi kontainer dan melakukan survei independen untuk melindungi hak klaim asuransi Anda secara penuh.";
                $prevention = 'Terapkan prosedur pre-trip inspection (PTI) ketat sebelum kontainer dilepas dari depo asal.';
                break;

            case 'MISROUTED':
            case 'DOCUMENTATION_ISSUE':
            default:
                $rootCause = "Ketidakcocokan data manifes kapal atau pelabuhan tujuan akhir (Port of Discharge) pada dokumen Bill of Lading (B/L) sistem.";
                $resolutionEta = '24 - 48 Jam Kerja';
                $demurrageRisk = 'Sedang (Biaya administrasi revisi manifes)';
                $mitigationSop = [
                    'Terbitkan Bill of Lading koreksi (Amended B/L) dan lakukan validasi silang nomor peti kemas.',
                    'Instruksikan agen pelayaran lokal untuk memperbarui manifes inward kapal ke otoritas pelabuhan.',
                    'Sinkronisasikan nomor kontainer ke sistem tracking otomatis CargoTrace.'
                ];
                $customerDraft = "Yth. Pelanggan, dokumen pengiriman Anda (#{$shipmentNumber}) sedang dalam pembaruan sinkronisasi manifes rute. Tim operasional telah melakukan penyesuaian administratif untuk memastikan kargo tiba di tujuan yang tepat tanpa hambatan.";
                $prevention = 'Terapkan validasi digital ganda (electronic shipping instruction) saat proses booking shipment.';
                break;
        }

        return [
            'status' => 'success',
            'ai_engine' => 'CargoTrace Smart Exception Resolution Copilot v2.5',
            'timestamp' => Carbon::now()->toIso8601String(),
            'exception_type' => $type,
            'severity' => $severity,
            'shipment_number' => $shipmentNumber,
            'location' => $location,
            'cargo_type' => $cargoType,
            'root_cause_analysis' => $rootCause,
            'resolution_eta' => $resolutionEta,
            'demurrage_risk' => $demurrageRisk,
            'mitigation_sop' => $mitigationSop,
            'customer_message_draft' => $customerDraft,
            'preventive_strategy' => $prevention,
        ];
    }

    /**
     * AI Shipment Health & Predictive Assessment.
     */
    public function analyzeShipmentHealth(array $data): array
    {
        $shipmentNumber = $data['shipment_number'] ?? 'N/A';
        $status = strtoupper($data['current_status'] ?? 'IN_TRANSIT');
        $isDelayed = (bool) ($data['is_delayed'] ?? false);
        $delayMinutes = (int) ($data['delay_minutes'] ?? 0);
        $delaySeverity = strtoupper($data['delay_severity'] ?? 'LOW');
        $openExceptionsCount = (int) ($data['open_exceptions_count'] ?? 0);
        $origin = $data['origin']['city'] ?? ($data['origin']['name'] ?? 'Pelabuhan Asal');
        $destination = $data['destination']['city'] ?? ($data['destination']['name'] ?? 'Pelabuhan Tujuan');
        $weather = $data['destination_weather'] ?? [];

        // Base health score starts at 100
        $healthScore = 100;
        $riskFactors = [];

        if ($isDelayed) {
            $deduction = match ($delaySeverity) {
                'HIGH' => 35,
                'MEDIUM' => 20,
                default => 10,
            };
            $healthScore -= $deduction;
            $delayHours = round($delayMinutes / 60, 1);
            $riskFactors[] = "Keterlambatan aktif: Terjadi deviasi jadwal {$delayHours} jam dengan keparahan {$delaySeverity}.";
        }

        if ($openExceptionsCount > 0) {
            $healthScore -= ($openExceptionsCount * 15);
            $riskFactors[] = "Terdeteksi {$openExceptionsCount} kendala gangguan operasional (Exception) aktif yang belum terselesaikan.";
        }

        // Weather evaluation at destination port
        $windKnots = (float) ($weather['wind_knots'] ?? 10);
        if ($windKnots > 25) {
            $healthScore -= 10;
            $riskFactors[] = "Kondisi angin maritim kencang ({$windKnots} knots) di perairan tujuan ({$destination}).";
        }

        $healthScore = max(15, min(100, $healthScore));
        $healthGrade = $healthScore >= 80 ? 'OPTIMAL' : ($healthScore >= 60 ? 'WASPADA (MODERATE RISK)' : 'KRITIS (HIGH RISK)');

        return [
            'status' => 'success',
            'ai_engine' => 'CargoTrace Shipment Health & Reliability AI v2.5',
            'timestamp' => Carbon::now()->toIso8601String(),
            'shipment_number' => $shipmentNumber,
            'health_score' => $healthScore,
            'health_grade' => $healthGrade,
            'route' => "{$origin} ➔ {$destination}",
            'risk_factors' => !empty($riskFactors) ? $riskFactors : ['Semua parameter pelayaran berada dalam batas toleransi SLA normal.', 'Kondisi cuaca pelabuhan bersahabat.', 'Tidak ada kendala kepabeanan terbuka.'],
            'executive_brief' => "Evaluasi AI terhadap pengiriman {$shipmentNumber}: Status kargo berada pada indeks kesehatan {$healthScore}/100 ({$healthGrade}). " . ($isDelayed ? "Diperlukan tindakan mitigasi keterlambatan segera." : "Pelayaran armada berjalan sesuai jadwal kontrak."),
            'priority_recommendations' => $isDelayed || $openExceptionsCount > 0
                ? [
                    'Kirimkan notifikasi courtesy kepada Consignee mengenai deviasi jadwal.',
                    'Periksa modul Exceptions untuk menjalankan SOP pemulihan kendala.',
                    'Konfirmasi ketersediaan slot dermaga kedatangan dengan operator terminal di ' . $destination . '.'
                ]
                : [
                    'Pertahankan pemantauan berkala via sistem telemetri satelit.',
                    'Persiapkan dokumen kepabeanan impor/ekspor sebelum kapal tiba di perairan labuh.'
                ]
        ];
    }

    private function getRiskBadgeColor(string $level): string
    {
        return match ($level) {
            'KRITIS' => 'rose',
            'TINGGI' => 'amber',
            'SEDANG - TINGGI' => 'orange',
            'SEDANG' => 'blue',
            default => 'emerald',
        };
    }
}

