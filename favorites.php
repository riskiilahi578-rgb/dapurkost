<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$favorites = getFavoritesByUser($_SESSION['user_id']);

require __DIR__ . '/includes/header.php';
?>

<div class="flex-between">
    <h1>⭐ Favorit Saya</h1>
</div>

<?php if (empty($favorites)): ?>
    <div class="empty-state">Kamu belum menyimpan resep apapun. Yuk jelajahi dan simpan resep favoritmu!</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($favorites as $r): ?>
            <div class="card">
                <?php if ($r['foto']): ?>
                    <img class="card-foto" src="assets/uploads/<?= e($r['foto']) ?>" alt="<?= e($r['nama']) ?>">
                <?php else: ?>
                    <div class="card-foto-kosong">Belum ada foto</div>
                <?php endif; ?>

                <span class="badge"><?= e(ucfirst($r['kategori'])) ?></span>
                <h3><?= e($r['nama']) ?></h3>

                <div class="meta-info">
                    <?php if ($r['waktu_menit']): ?><span>⏱️ <?= (int)$r['waktu_menit'] ?> menit</span><?php endif; ?>
                    <?php if ($r['biaya']): ?><span>💰 ±Rp<?= number_format((int)$r['biaya'], 0, ',', '.') ?></span><?php endif; ?>
                </div>

                <p><?= e($r['bahan']) ?></p>

                <div class="card-actions">
                    <a href="show.php?id=<?= $r['id'] ?>" class="btn btn-secondary">Lihat</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
