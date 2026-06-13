import React, { useState, useEffect } from 'react';
import laporanService from '../api/laporanService';

const Dashboard = () => {
    const [stats, setStats] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchStats = async () => {
            try {
                const data = await laporanService.getStats();
                setStats(data);
            } catch (err) {
                console.error(err);
            } finally {
                setLoading(false);
            }
        };
        fetchStats();
    }, []);

    if (loading) return <div>Loading...</div>;

    return (
        <div>
            <h2 className="mb-4">Dashboard</h2>
            <div className="row g-4 mb-5">
                <div className="col-md-3">
                    <div className="card border-0 shadow-sm p-3">
                        <div className="d-flex align-items-center">
                            <div className="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                                <i className="bi bi-file-earmark-text fs-4"></i>
                            </div>
                            <div>
                                <div className="text-muted small">Total Laporan</div>
                                <div className="fs-4 fw-bold">{stats?.total || 0}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card border-0 shadow-sm p-3">
                        <div className="d-flex align-items-center">
                            <div className="bg-success bg-opacity-10 p-3 rounded-circle me-3 text-success">
                                <i className="bi bi-check-circle fs-4"></i>
                            </div>
                            <div>
                                <div className="text-muted small">Ringan</div>
                                <div className="fs-4 fw-bold">{stats?.ringan || 0}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card border-0 shadow-sm p-3">
                        <div className="d-flex align-items-center">
                            <div className="bg-warning bg-opacity-10 p-3 rounded-circle me-3 text-warning">
                                <i className="bi bi-exclamation-triangle fs-4"></i>
                            </div>
                            <div>
                                <div className="text-muted small">Sedang</div>
                                <div className="fs-4 fw-bold">{stats?.sedang || 0}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card border-0 shadow-sm p-3">
                        <div className="d-flex align-items-center">
                            <div className="bg-danger bg-opacity-10 p-3 rounded-circle me-3 text-danger">
                                <i className="bi bi-x-circle fs-4"></i>
                            </div>
                            <div>
                                <div className="text-muted small">Berat</div>
                                <div className="fs-4 fw-bold">{stats?.berat || 0}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h4 className="mb-3">Laporan Terbaru</h4>
            <div className="card border-0 shadow-sm">
                <div className="table-responsive">
                    <table className="table table-hover mb-0">
                        <thead className="table-light">
                            <tr>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {stats?.terbaru?.map((item) => (
                                <tr key={item.id}>
                                    <td>{item.lokasi_fasilitas}</td>
                                    <td>{new Date(item.waktu_laporan).toLocaleString()}</td>
                                    <td>{item.jumlah_fasilitas_rusak}</td>
                                    <td>
                                        <span className={`badge ${
                                            item.status_kerusakan === 'Ringan' ? 'bg-success' :
                                            item.status_kerusakan === 'Sedang' ? 'bg-warning text-dark' : 'bg-danger'
                                        }`}>
                                            {item.status_kerusakan}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                            {(!stats?.terbaru || stats.terbaru.length === 0) && (
                                <tr>
                                    <td colSpan="4" className="text-center py-4 text-muted">Belum ada laporan</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;
