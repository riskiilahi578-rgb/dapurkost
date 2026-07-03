<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
requireAdmin(); // hanya admin yang boleh ke sini

require __DIR__ . '/includes/header.php';
?>

<h1>Tambah Resep</h1>

<div class="form-card">
    <form method="POST" action="store.php" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Resep</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="makanan">Makanan</option>
                <option value="minuman">Minuman</option>
            </select>
        </div>
        <div class="form-group">
            <label>Foto Resep</label>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <div class="help-text">Format: JPG, PNG, atau WEBP.</div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Waktu Masak (menit)</label>
                <input type="number" name="waktu_menit" min="0" placeholder="misal: 15">
            </div>
            <div class="form-group">
                <label>Porsi</label>
                <input type="number" name="porsi" min="0" placeholder="misal: 1">
            </div>
            <div class="form-group">
                <label>Estimasi Biaya (Rp)</label>
                <input type="number" name="biaya" min="0" placeholder="misal: 12000">
            </div>
        </div>
        <div class="form-group checkbox-inline">
            <input type="checkbox" name="tanpa_kompor" id="tanpa_kompor" value="1">
            <label for="tanpa_kompor" style="margin:0;">Bisa dimasak tanpa kompor (rice cooker/microwave)</label>
        </div>
        <div class="form-group">
            <label>Bahan-bahan</label>
            <textarea name="bahan" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label>Langkah Memasak</label>
            <textarea name="langkah" rows="6" required></textarea>
        </div>
        <div class="form-group checkbox-inline">
            <input type="checkbox" name="populer" id="populer" value="1">
            <label for="populer" style="margin:0;">Tampilkan di Resep Populer</label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
