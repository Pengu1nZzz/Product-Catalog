import axios from 'axios';

const TOKEN_KEY = 'product_catalog_token';
const USER_KEY = 'product_catalog_user';

export const apiClient = axios.create({
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        Accept: 'application/json',
    },
});

apiClient.interceptors.request.use((config) => {
    const token = getAuthToken();

    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
});

export function getAuthToken() {
    return window.localStorage.getItem(TOKEN_KEY);
}

export function setAuthSession(token, user) {
    window.localStorage.setItem(TOKEN_KEY, token);
    window.localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export function clearAuthSession() {
    window.localStorage.removeItem(TOKEN_KEY);
    window.localStorage.removeItem(USER_KEY);
}

export function getAuthUser() {
    const raw = window.localStorage.getItem(USER_KEY);

    return raw ? JSON.parse(raw) : null;
}
