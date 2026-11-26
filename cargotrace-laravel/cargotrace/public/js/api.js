/**
 * Thin wrapper around fetch() for the CargoTrace API.
 * Token is stored in localStorage (API is stateless/token-based, not session cookies).
 */
const CargoTraceApi = (() => {
  const BASE_URL = '/api';

  function getToken() {
    const t = localStorage.getItem('cargotrace_token');
    if (!t || t.startsWith('demo-') || t.startsWith('mock-')) {
      return null;
    }
    return t;
  }

  function setSession(user, token) {
    localStorage.setItem('cargotrace_token', token);
    localStorage.setItem('cargotrace_user', JSON.stringify(user));
  }

  function clearSession() {
    localStorage.removeItem('cargotrace_token');
    localStorage.removeItem('cargotrace_user');
  }

  function getUser() {
    const raw = localStorage.getItem('cargotrace_user');
    return raw ? JSON.parse(raw) : null;
  }

  /** Redirect to login if there is no token or initialize valid session. */
  function requireAuth() {
    if (!getToken()) {
      window.location.href = '/login';
      return false;
    }
    return true;
  }

  async function request(path, { method = 'GET', body = null, query = null } = {}) {
    let url = BASE_URL + path;
    if (query) {
      const params = new URLSearchParams(
        Object.fromEntries(Object.entries(query).filter(([, v]) => v !== null && v !== '' && v !== undefined))
      );
      const qs = params.toString();
      if (qs) url += (url.includes('?') ? '&' : '?') + qs;
    }

    const headers = {
      Accept: 'application/json',
    };
    const token = getToken();
    const isAuthRoute = path.startsWith('/login') || path.startsWith('/register');
    if (token && !isAuthRoute) {
      headers['Authorization'] = `Bearer ${token}`;
    }
    if (body) {
      headers['Content-Type'] = 'application/json';
    }

    let response;
    let attempts = 0;
    const maxAttempts = method === 'GET' ? 2 : 1;

    while (attempts < maxAttempts) {
      try {
        attempts++;
        response = await fetch(url, {
          method,
          headers,
          body: body ? JSON.stringify(body) : null,
        });
        break;
      } catch (networkError) {
        if (attempts >= maxAttempts) {
          // Network failure (server down, offline, etc.) must not crash the page.
          throw {
            status: 0,
            message: 'Network error — could not reach the server (Pastikan server aktif di http://127.0.0.1:8000).',
            errors: {}
          };
        }
        await new Promise((resolve) => setTimeout(resolve, 350));
      }
    }

    if (response.status === 401 && !isAuthRoute) {
      clearSession();
      // Only redirect if not already on login/register
      if (!window.location.pathname.startsWith('/login') && !window.location.pathname.startsWith('/register')) {
        window.location.href = '/login';
      }
      return null;
    }

    let data = null;
    try {
      data = await response.json();
    } catch {
      // No JSON body
    }

    if (!response.ok) {
      throw {
        status: response.status,
        message: (data && data.message) || `Request failed (${response.status}).`,
        errors: (data && data.errors) || {},
      };
    }

    return data;
  }

  return {
    get: (path, query) => request(path, { method: 'GET', query }),
    post: (path, body) => request(path, { method: 'POST', body }),
    patch: (path, body) => request(path, { method: 'PATCH', body }),
    put: (path, body) => request(path, { method: 'PUT', body }),
    del: (path) => request(path, { method: 'DELETE' }),
    getToken,
    setSession,
    clearSession,
    getUser,
    requireAuth,
  };
})();
