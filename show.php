<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

$id = $_GET['id'] ?? 0;
$recipe = getRecipeById($id);

if (!$recipe) {
    header('Location: index.php');
    exit;
}

$userId = $_SESSION['user_id'] ?? null;
$jumlahLike = countLikes($id);
$sudahLike = hasLiked($id, $userId);
$sudahFavorit = isFavorited($id, $userId);
$komentarList = getComments($id);

require __DIR__ . '/includes/header.php';
?>

<div class="detail-card">
    <?php if ($recipe['foto']): ?>
        <img class="detail-foto" src="assets/uploads/<?= e($recipe['foto']) ?>" alt="<?= e($recipe['nama']) ?>">
    <?php endif; ?>

    <span class="badge"><?= e(ucfirst($recipe['kategori'])) ?></span>
    <?php if ($recipe['populer']): ?>
        <span class="badge badge-populer">Populer</span>
    <?php endif; ?>
    <?php if ($recipe['tanpa_kompor']): ?>
        <span class="badge badge-info">Tanpa Kompor</span>
    <?php endif; ?>

    <h2><?= e($recipe['nama']) ?></h2>

    <div class="meta-info meta-info-besar">
        <?php if ($recipe['waktu_menit']): ?><span>⏱️ <?= (int)$recipe['waktu_menit'] ?> menit</span><?php endif; ?>
        <?php if ($recipe['porsi']): ?><span>🍽️ <?= (int)$recipe['porsi'] ?> porsi</span><?php endif; ?>
        <?php if ($recipe['biaya']): ?><span>💰 ±Rp<?= number_format((int)$recipe['biaya'], 0, ',', '.') ?></span><?php endif; ?>
    </div>

    <h4>Bahan-bahan</h4>
    <p><?= e($recipe['bahan']) ?></p>

    <h4>Langkah Memasak</h4>
    <p><?= e($recipe['langkah']) ?></p>

    <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="index.php" class="btn btn-secondary">Kembali</a>

        <?php if (isLoggedIn()): ?>
            <form method="POST" action="like.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                <button type="submit" class="btn <?= $sudahLike ? 'btn-danger' : 'btn-secondary' ?>">
                    <?= $sudahLike ? '❤️ Disukai' : '🤍 Suka' ?> (<?= $jumlahLike ?>)
                </button>
            </form>
            <form method="POST" action="favorite.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                <button type="submit" class="btn <?= $sudahFavorit ? 'btn-warning' : 'btn-secondary' ?>">
                    <?= $sudahFavorit ? '⭐ Tersimpan' : '☆ Simpan' ?>
                </button>
            </form>
        <?php else: ?>
            <span class="help-text">❤️ <?= $jumlahLike ?> suka &middot; <a href="login.php">Login</a> untuk suka atau simpan resep ini.</span>
        <?php endif; ?>

        <?php if (isAdmin()): ?>
            <a href="edit.php?id=<?= $recipe['id'] ?>" class="btn btn-warning">Edit</a>
        <?php endif; ?>
    </div>
</div>

<div class="detail-card" style="margin-top: 1.5rem;">
    <h4 style="margin-top:0;">💬 Komentar &amp; Tips (<?= count($komentarList) ?>)</h4>

    <?php if (isLoggedIn()): ?>
        <form method="POST" action="comment.php" style="margin-bottom: 1.5rem;">
            <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
            <div class="form-group">
                <textarea name="isi" rows="3" placeholder="Bagikan tips atau pengalamanmu masak resep ini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </form>
    <?php else: ?>
        <p class="help-text" style="margin-bottom:1.5rem;"><a href="login.php">Login</a> dulu untuk kasih komentar atau tips.</p>
    <?php endif; ?>

    <?php if (empty($komentarList)): ?>
        <p class="help-text">Belum ada komentar. Jadilah yang pertama!</p>
    <?php else: ?>
        <?php foreach ($komentarList as $k): ?>
            <div class="comment-item">
                <strong><?= e($k['nama_pengirim']) ?></strong>
                <p><?= e($k['isi']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
