import React from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';
import DashboardLayout from './layouts/DashboardLayout';
import Dashboard from './pages/Dashboard';
import LaporanList from './pages/LaporanList';
import LaporanForm from './pages/LaporanForm';
import Login from './pages/Login';
import Register from './pages/Register';

const PrivateRoute = ({ children }) => {
    const { user, loading } = useAuth();
    
    if (loading) return <div>Loading...</div>;
    return user ? children : <Navigate to="/login" />;
};

function App() {
    return (
        <AuthProvider>
            <Router>
                <Routes>
                    <Route path="/login" element={<Login />} />
                    <Route path="/register" element={<Register />} />
                    
                    <Route path="/" element={<PrivateRoute><DashboardLayout /></PrivateRoute>}>
                        <Route index element={<Dashboard />} />
                        <Route path="laporan" element={<LaporanList />} />
                        <Route path="laporan/create" element={<LaporanForm />} />
                        <Route path="laporan/edit/:id" element={<LaporanForm />} />
                    </Route>
                </Routes>
            </Router>
        </AuthProvider>
    );
}

export default App;
