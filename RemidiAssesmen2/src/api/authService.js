import axiosInstance from './axiosConfig';

const authService = {
    login: async (email, password) => {
        const response = await axiosInstance.post('/auth/login', { email, password });
        return response.data;
    },
    register: async (nama, email, password) => {
        const response = await axiosInstance.post('/auth/register', { nama, email, password });
        return response.data;
    },
    logout: async () => {
        const response = await axiosInstance.post('/auth/logout');
        return response.data;
    },
    getCurrentUser: async () => {
        const response = await axiosInstance.get('/auth/me');
        return response.data;
    }
};

export default authService;
