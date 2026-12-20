import { post, getSession, saveSession, clearSession } from './BaseService.js';

export async function login(E_mail, Password) {
    let session;
    try {
        session = await post('auth/login', {
            E_mail, Password, type: 'user'
        });
    } catch (error) {
        if (error.status !== 401) throw error;
        session = await post('auth/login', {
            E_mail, Password, type: 'staff'
        });
    }
    saveSession(session);
    return session.user;
}

export async function register(data) {
    const session = await post('auth/register', data);
    saveSession(session);
    return session.user;
}

export const logout = clearSession;
export const currentUser = () => getSession()?.user ?? null;
