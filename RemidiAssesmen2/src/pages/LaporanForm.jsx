import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import laporanService from '../api/laporanService';

const LaporanForm = () => {
    const { id } = useParams();
    const navigate = useNavigate();
    const isEdit = !!id;

    const [formData, setFormData] = useState({
        lokasi_fasilitas: '',
        waktu_laporan: new Date().toISOString().slice(0, 16),
        jumlah_fasilitas_rusak: 0,
        deskripsi: '',
        foto_bukti: null
    });
    const [preview, setPreview] = useState(null);
    const [loading, setLoading] = useState(isEdit);

    useEffect(() => {
        if (isEdit) {
            const fetchLaporan = async () => {
                try {
                    const data = await laporanService.getById(id);
                    setFormData({
                        lokasi_fasilitas: data.lokasi_fasilitas,
                        waktu_laporan: new Date(data.waktu_laporan).toISOString().slice(0, 16),
                        jumlah_fasilitas_rusak: data.jumlah_fasilitas_rusak,
                        deskripsi: data.deskripsi || '',
                        foto_bukti: null
                    });
                    if (data.foto_bukti) {
                        setPreview(`http://localhost/remidi%20assesmen/RemidiAssesmen2/api/uploads/${data.foto_bukti}`);
                    }
                } catch (err) {
                    alert('Gagal mengambil data laporan');
                    navigate('/laporan');
                } finally {
                    setLoading(false);
                }
            };
            fetchLaporan();
        }
    }, [id, isEdit, navigate]);

    const handleChange = (e) => {
        const { name, value, files } = e.target;
        if (name === 'foto_bukti') {
            const file = files[0];
            setFormData({ ...formData, [name]: file });
            if (file) {
                const reader = new FileReader();
                reader.onloadend = () => setPreview(reader.result);
                reader.readAsDataURL(file);
            }
        } else {
            setFormData({ ...formData, [name]: value });
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        const data = new FormData();
        Object.keys(formData).forEach(key => {
            if (formData[key] !== null) {
                data.append(key, formData[key]);
            }
        });

        try {
            if (isEdit) {
                await laporanService.update(id, data);
            } else {
                await laporanService.create(data);
            }
            navigate('/laporan');
        } catch (err) {
            alert('Gagal menyimpan laporan');
        }
    };

    if (loading) return <div>Loading...</div>;

    return (
        <div className="card border-0 shadow-sm mx-auto" style={{ maxWidth: '800px' }}>
            <div className="card-body p-4">
                <h2 className="mb-4">{isEdit ? 'Edit Laporan' : 'Tambah Laporan'}</h2>
                <form onSubmit={handleSubmit}>
                    <div className="mb-3">
                        <label className="form-label">Lokasi Fasilitas</label>
                        <input type="text" name="lokasi_fasilitas" className="form-control" value={formData.lokasi_fasilitas} onChange={handleChange} required />
                    </div>
                    <div className="row mb-3">
                        <div className="col-md-6">
                            <label className="form-label">Waktu Laporan</label>
                            <input type="datetime-local" name="waktu_laporan" className="form-control" value={formData.waktu_laporan} onChange={handleChange} required />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label">Jumlah Fasilitas Rusak</label>
                            <input type="number" name="jumlah_fasilitas_rusak" className="form-control" value={formData.jumlah_fasilitas_rusak} onChange={handleChange} required min="1" />
                        </div>
                    </div>
                    <div className="mb-3">
                        <label className="form-label">Deskripsi</label>
                        <textarea name="deskripsi" className="form-control" rows="4" value={formData.deskripsi} onChange={handleChange}></textarea>
                    </div>
                    <div className="mb-4">
                        <label className="form-label">Foto Bukti</label>
                        <input type="file" name="foto_bukti" className="form-control" onChange={handleChange} accept="image/*" />
                        {preview && (
                            <div className="mt-3">
                                <img src={preview} alt="Preview" className="img-thumbnail" style={{ maxHeight: '200px' }} />
                            </div>
                        )}
                    </div>
                    <div className="d-flex gap-2">
                        <button type="submit" className="btn btn-primary px-4">
                            {isEdit ? 'Perbarui' : 'Simpan'} Laporan
                        </button>
                        <button type="button" className="btn btn-light px-4" onClick={() => navigate('/laporan')}>Batal</button>
                    </div>
                </form>
            </div>
        </div>
    );
};

export default LaporanForm;
