import React from 'react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';

const DashboardLayout = () => {
    const { user, logout } = useAuth();
    const navigate = useNavigate();

    const handleLogout = async () => {
        await logout();
        navigate('/login');
    };

    return (
        <div className="d-flex">
            <div className="sidebar bg-primary col-md-2 text-white" style={{ minHeight: '100vh' }}>
                <div className="brand p-4 fs-4 fw-bold border-bottom border-primary-subtle">
                    <i className="bi bi-building"></i> SmartCampus
                </div>
                <nav className="mt-3">
                    <NavLink to="/" className={({ isActive }) => `nav-link p-3 d-block text-white ${isActive ? 'bg-primary-dark shadow-sm' : 'opacity-75'}`} end>
                        <i className="bi bi-speedometer2 me-2"></i> Dashboard
                    </NavLink>
                    <NavLink to="/laporan" className={({ isActive }) => `nav-link p-3 d-block text-white ${isActive ? 'bg-primary-dark shadow-sm' : 'opacity-75'}`} end>
                        <i className="bi bi-file-earmark-text me-2"></i> Laporan
                    </NavLink>
                    <NavLink to="/laporan/create" className={({ isActive }) => `nav-link p-3 d-block text-white ${isActive ? 'bg-primary-dark shadow-sm' : 'opacity-75'}`}>
                        <i className="bi bi-plus-circle me-2"></i> Tambah Laporan
                    </NavLink>
                    <hr className="mx-3 opacity-25" />
                    <button onClick={handleLogout} className="btn btn-link nav-link p-3 d-block text-danger w-100 text-start border-0">
                        <i className="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </nav>
                <div className="mt-auto p-4 opacity-75 small">
                    Login sebagai:<br />
                    <strong className="text-white">{user?.nama}</strong>
                </div>
            </div>
            <div className="col-md-10 main-content bg-light p-4">
                <Outlet />
            </div>

            <style>{`
                .nav-link:hover { background: rgba(255,255,255,0.1); }
                .bg-primary-dark { background: rgba(0,0,0,0.2); }
                .sidebar { background-color: #1a237e !important; }
            `}</style>
        </div>
    );
};

export default DashboardLayout;
