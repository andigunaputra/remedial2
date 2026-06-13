import axiosInstance from './axiosConfig';

const laporanService = {
    getAll: async () => {
        const response = await axiosInstance.get('/laporan');
        return response.data;
    },
    getById: async (id) => {
        const response = await axiosInstance.get(`/laporan/${id}`);
        return response.data;
    },
    create: async (formData) => {
        const response = await axiosInstance.post('/laporan', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        return response.data;
    },
    update: async (id, formData) => {
        // We use POST with ID for multipart update in our simple PHP API
        const response = await axiosInstance.post(`/laporan/${id}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        return response.data;
    },
    delete: async (id) => {
        const response = await axiosInstance.delete(`/laporan/${id}`);
        return response.data;
    },
    getStats: async () => {
        const response = await axiosInstance.get('/dashboard/stats');
        return response.data;
    }
};

export default laporanService;
