import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const Register = () => {
    const [formData, setFormData] = useState({ nama: '', email: '', password: '' });
    const [error, setError] = useState('');
    const [success, setSuccess] = useState('');
    const { register } = useAuth();
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setSuccess('');
        try {
            await register(formData.nama, formData.email, formData.password);
            setSuccess('Registrasi berhasil! Mengalihkan ke halaman login...');
            setTimeout(() => navigate('/login'), 2000);
        } catch (err) {
            setError(err.response?.data?.error || 'Registrasi gagal');
        }
    };

    return (
        <div className="min-vh-100 d-flex align-items-center justify-content-center bg-light">
            <div className="card border-0 shadow-sm p-4" style={{ width: '400px' }}>
                <div className="text-center mb-4">
                    <h2 className="fw-bold text-primary">SmartCampus</h2>
                    <p className="text-muted">Buat akun baru</p>
                </div>
                {error && <div className="alert alert-danger py-2 small">{error}</div>}
                {success && <div className="alert alert-success py-2 small">{success}</div>}
                <form onSubmit={handleSubmit}>
                    <div className="mb-3">
                        <label className="form-label">Nama Lengkap</label>
                        <input type="text" className="form-control" value={formData.nama} onChange={(e) => setFormData({...formData, nama: e.target.value})} required placeholder="John Doe" />
                    </div>
                    <div className="mb-3">
                        <label className="form-label">Email</label>
                        <input type="email" className="form-control" value={formData.email} onChange={(e) => setFormData({...formData, email: e.target.value})} required placeholder="email@kampus.ac.id" />
                    </div>
                    <div className="mb-4">
                        <label className="form-label">Password</label>
                        <input type="password" className="form-control" value={formData.password} onChange={(e) => setFormData({...formData, password: e.target.value})} required placeholder="minimal 6 karakter" minLength="6" />
                    </div>
                    <button type="submit" className="btn btn-primary w-100 py-2 mb-3">Daftar</button>
                    <div className="text-center small">
                        Sudah punya akun? <Link to="/login" className="text-decoration-none">Masuk di sini</Link>
                    </div>
                </form>
            </div>
        </div>
    );
};

export default Register;
