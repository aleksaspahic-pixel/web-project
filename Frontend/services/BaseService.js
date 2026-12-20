const API_URL = new URL('../../Backend/api/', import.meta.url);
const SESSION_KEY = 'multiplex.session';

export function getSession() {
    try {
        const session = JSON.parse(sessionStorage.getItem(SESSION_KEY) || 'null');
        if (!session?.token || !session?.user) return null;
        const encoded = session.token.split('.')[1];
        const payload = JSON.parse(atob(encoded.replace(/-/g, '+').replace(/_/g, '/')));
        if (typeof payload.exp !== 'number' || payload.exp <= Date.now() / 1000) {
            clearSession();
            return null;
        }
        return session;
    } catch {
        clearSession();
        return null;
    }
}
export function saveSession(session) {
    sessionStorage.setItem(SESSION_KEY, JSON.stringify({ token: session.token, user: session.user }));
}
export function clearSession() {
    sessionStorage.removeItem(SESSION_KEY);
}
export class ApiError extends Error {
    constructor(message, status = 0) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
    }
}
export async function request(endpoint, method = 'GET', data, { auth = false } = {}) {
    const path = endpoint.replace(/^\/+/, '');
    const url = new URL(path, API_URL);
    const options = { method, headers: { Accept: 'application/json' } };
    if (auth) {
        const session = getSession();
        if (!session) throw new ApiError('Please log in again.', 401);
        options.headers.Authorization = 'Bearer ' + session.token;
    }
    if (data !== undefined) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }
    let response;
    try {
        response = await fetch(url, options);
    } catch {
        throw new ApiError('Cannot connect to the server. Check Apache and MySQL.');
    }
    let result;
    try {
        result = await response.json();
    } catch {
        throw new ApiError('The server returned an unexpected response (HTTP ' + response.status + ').', response.status);
    }
    if (!response.ok || result.success !== true) {
        if (response.status === 401 && auth) {
            clearSession();
            window.dispatchEvent(new Event('multiplex:session-expired'));
        }
        throw new ApiError(result.message || 'Request failed.', response.status);
    }
    return result.data;
}
export const get = (path, options) => request(path, 'GET', undefined, options);
export const post = (path, data, options) => request(path, 'POST', data, options);
export const put = (path, data, options) => request(path, 'PUT', data, options);
export const remove = (path, options) => request(path, 'DELETE', undefined, options);
