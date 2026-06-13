import axios from 'axios';

const axiosInstance = axios.create({
    baseURL: 'http://localhost/remidi%20assesmen/RemidiAssesmen2/api',
    withCredentials: true, // Important for sessions
    headers: {
        'Content-Type': 'application/json',
    },
});

export default axiosInstance;
