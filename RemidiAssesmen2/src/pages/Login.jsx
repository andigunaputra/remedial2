import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const Login = () => {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const { login } = useAuth();
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        try {
            await login(email, password);
            navigate('/');
        } catch (err) {
            setError(err.response?.data?.error || 'Login gagal');
        }
    };

    return (
        <div className="min-vh-100 d-flex align-items-center justify-content-center bg-light">
            <div className="card border-0 shadow-sm p-4" style={{ width: '400px' }}>
                <div className="text-center mb-4">
                    <h2 className="fw-bold text-primary">SmartCampus</h2>
                    <p className="text-muted">Silakan masuk ke akun Anda</p>
                </div>
                {error && <div className="alert alert-danger py-2 small">{error}</div>}
                <form onSubmit={handleSubmit}>
                    <div className="mb-3">
                        <label className="form-label">Email</label>
                        <input type="email" className="form-control" value={email} onChange={(e) => setEmail(e.target.value)} required placeholder="email@kampus.ac.id" />
                    </div>
                    <div className="mb-4">
                        <label className="form-label">Password</label>
                        <input type="password" className="form-control" value={password} onChange={(e) => setPassword(e.target.value)} required placeholder="••••••••" />
                    </div>
                    <button type="submit" className="btn btn-primary w-100 py-2 mb-3">Masuk</button>
                    <div className="text-center small">
                        Belum punya akun? <Link to="/register" className="text-decoration-none">Daftar sekarang</Link>
                    </div>
                </form>
            </div>
        </div>
    );
};

export default Login;
