import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import laporanService from '../api/laporanService';

const LaporanList = () => {
    const [laporans, setLaporans] = useState([]);
    const [loading, setLoading] = useState(true);

    const fetchLaporans = async () => {
        try {
            const data = await laporanService.getAll();
            setLaporans(data);
        } catch (err) {
            console.error(err);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchLaporans();
    }, []);

    const handleDelete = async (id) => {
        if (window.confirm('Yakin ingin menghapus laporan ini?')) {
            try {
                await laporanService.delete(id);
                fetchLaporans();
            } catch (err) {
                alert('Gagal menghapus laporan');
            }
        }
    };

    if (loading) return <div>Loading...</div>;

    return (
        <div>
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Laporan</h2>
                <Link to="/laporan/create" className="btn btn-primary">
                    <i className="bi bi-plus-circle me-2"></i> Tambah Laporan
                </Link>
            </div>

            <div className="card border-0 shadow-sm">
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0">
                        <thead className="table-light">
                            <tr>
                                <th>Foto</th>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {laporans.map((item) => (
                                <tr key={item.id}>
                                    <td>
                                        {item.foto_bukti ? (
                                            <img src={`http://localhost/remidi%20assesmen/RemidiAssesmen2/api/uploads/${item.foto_bukti}`} alt="bukti" className="rounded" style={{ width: '50px', height: '50px', objectFit: 'cover' }} />
                                        ) : (
                                            <div className="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" style={{ width: '50px', height: '50px' }}>
                                                <i className="bi bi-image text-muted"></i>
                                            </div>
                                        )}
                                    </td>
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
                                    <td>
                                        <Link to={`/laporan/edit/${item.id}`} className="btn btn-sm btn-outline-primary me-2">
                                            <i className="bi bi-pencil"></i>
                                        </Link>
                                        <button onClick={() => handleDelete(item.id)} className="btn btn-sm btn-outline-danger">
                                            <i className="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            ))}
                            {laporans.length === 0 && (
                                <tr>
                                    <td colSpan="6" className="text-center py-4 text-muted">Belum ada laporan</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default LaporanList;
