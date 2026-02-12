import axios from 'axios';

const api = axios.create({
    withCredentials: true,
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        Accept: 'application/json',
    },
});

let csrfReady = false;

export async function initCsrf() {
    if (!csrfReady) {
        await api.get('/sanctum/csrf-cookie');
        csrfReady = true;
    }
}

api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            window.location.href = '/login';
        }

        return Promise.reject(error);
    }
);

export default api;
