<?php
declare(strict_types=1);
?>
<!-- Modal Tambah / Edit Mahasiswa -->
<div class="modal-backdrop" id="formModal" role="dialog" aria-modal="true" aria-labelledby="formModalTitle">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="formModalTitle">Tambah Mahasiswa</h3>
            <button type="button" class="modal-close" data-close-modal="formModal" aria-label="Tutup">&times;</button>
        </div>
        <form id="mahasiswaForm" novalidate>
            <input type="hidden" id="mhsId" name="id" value="">
            <div class="modal-body">
                <div id="formErrorBox" class="alert alert-error" style="display: none;"></div>
                <div class="form-grid">
                    <div>
                        <label for="mhsNim">NIM *</label>
                        <input type="text" id="mhsNim" name="nim" placeholder="Contoh: 202501012" required>
                    </div>
                    <div>
                        <label for="mhsNama">Nama Lengkap *</label>
                        <input type="text" id="mhsNama" name="nama_lengkap" placeholder="Nama sesuai KTP/Ijazah" required>
                    </div>
                    <div>
                        <label for="mhsEmail">Email *</label>
                        <input type="email" id="mhsEmail" name="email" placeholder="nama@student.i-tech.ac.id" required>
                    </div>
                    <div>
                        <label for="mhsNoHp">No. HP / WhatsApp *</label>
                        <input type="text" id="mhsNoHp" name="no_hp" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div>
                        <label for="mhsJk">Jenis Kelamin *</label>
                        <select id="mhsJk" name="jenis_kelamin" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label for="mhsAngkatan">Angkatan *</label>
                        <input type="number" id="mhsAngkatan" name="angkatan" min="2015" max="2030" value="2025" required>
                    </div>
                    <div>
                        <label for="mhsProdi">Program Studi *</label>
                        <select id="mhsProdi" name="program_studi" required>
                            <option value="Teknik Informatika">S1 Teknik Informatika</option>
                            <option value="Sistem Informasi">S1 Sistem Informasi</option>
                        </select>
                    </div>
                    <div>
                        <label for="mhsPeminatan">Peminatan *</label>
                        <select id="mhsPeminatan" name="peminatan" required></select>
                    </div>
                    <div>
                        <label for="mhsKelas">Jenis Kelas *</label>
                        <select id="mhsKelas" name="jenis_kelas" required>
                            <option value="Reguler/Hybrid">Reguler/Hybrid</option>
                            <option value="Karyawan">Karyawan</option>
                        </select>
                    </div>
                    <div>
                        <label for="mhsStatus">Status *</label>
                        <select id="mhsStatus" name="status" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                    <div class="full-width">
                        <label for="mhsAlamat">Alamat Domisili</label>
                        <textarea id="mhsAlamat" name="alamat" rows="2" placeholder="Alamat lengkap saat ini"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="formModal">Batal</button>
                <button type="submit" class="btn btn-primary" id="saveMhsBtn">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Mahasiswa -->
<div class="modal-backdrop" id="detailModal" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="detailModalTitle">Detail Mahasiswa</h3>
            <button type="button" class="modal-close" data-close-modal="detailModal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body" id="detailModalBody"></div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal="detailModal">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-backdrop" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="modal-dialog modal-sm">
        <div class="modal-header">
            <h3 id="deleteModalTitle">Hapus Data Mahasiswa</h3>
            <button type="button" class="modal-close" data-close-modal="deleteModal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <p id="deleteConfirmText" style="margin: 0; font-size: 14px; color: var(--slate-700);">
                Apakah Anda yakin ingin menghapus data mahasiswa ini?
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal="deleteModal">Batal</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
        </div>
    </div>
</div>
