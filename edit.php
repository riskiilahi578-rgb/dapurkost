<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
requireAdmin(); // hanya admin yang boleh ke sini

$id = $_GET['id'] ?? 0;
$recipe = getRecipeById($id);

if (!$recipe) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/includes/header.php';
?>

<h1>Edit Resep</h1>

<div class="form-card">
    <form method="POST" action="update.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $recipe['id'] ?>">

        <div class="form-group">
            <label>Nama Resep</label>
            <input type="text" name="nama" value="<?= e($recipe['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="makanan" <?= $recipe['kategori'] === 'makanan' ? 'selected' : '' ?>>Makanan</option>
                <option value="minuman" <?= $recipe['kategori'] === 'minuman' ? 'selected' : '' ?>>Minuman</option>
            </select>
        </div>

        <div class="form-group">
            <label>Foto Resep</label>
            <?php if ($recipe['foto']): ?>
                <img class="card-foto" src="assets/uploads/<?= e($recipe['foto']) ?>" alt="foto saat ini" style="max-width:200px;">
            <?php endif; ?>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <div class="help-text">Kosongkan jika tidak ingin ganti foto.</div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Waktu Masak (menit)</label>
                <input type="number" name="waktu_menit" min="0" value="<?= e($recipe['waktu_menit']) ?>">
            </div>
            <div class="form-group">
                <label>Porsi</label>
                <input type="number" name="porsi" min="0" value="<?= e($recipe['porsi']) ?>">
            </div>
            <div class="form-group">
                <label>Estimasi Biaya (Rp)</label>
                <input type="number" name="biaya" min="0" value="<?= e($recipe['biaya']) ?>">
            </div>
        </div>
        <div class="form-group checkbox-inline">
            <input type="checkbox" name="tanpa_kompor" id="tanpa_kompor" value="1" <?= $recipe['tanpa_kompor'] ? 'checked' : '' ?>>
            <label for="tanpa_kompor" style="margin:0;">Bisa dimasak tanpa kompor (rice cooker/microwave)</label>
        </div>

        <div class="form-group">
            <label>Bahan-bahan</label>
            <textarea name="bahan" rows="5" required><?= e($recipe['bahan']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Langkah Memasak</label>
            <textarea name="langkah" rows="6" required><?= e($recipe['langkah']) ?></textarea>
        </div>
        <div class="form-group checkbox-inline">
            <input type="checkbox" name="populer" id="populer" value="1" <?= $recipe['populer'] ? 'checked' : '' ?>>
            <label for="populer" style="margin:0;">Tampilkan di Resep Populer</label>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
