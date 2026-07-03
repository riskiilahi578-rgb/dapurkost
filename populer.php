<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

$populer = getPopularRecipes();

require __DIR__ . '/includes/header.php';
?>

<div class="tabs">
    <a href="index.php" class="tab">Halaman Awal</a>
    <a href="populer.php" class="tab active">Populer</a>
</div>

<div class="flex-between">
    <h1>🔥 Resep Populer</h1>
</div>

<?php if (empty($populer)): ?>
    <div class="empty-state">Belum ada resep yang ditandai populer.</div>
<?php else: ?>
    <div class="populer-grid">
        <?php foreach ($populer as $p): ?>
            <a href="show.php?id=<?= $p['id'] ?>" class="populer-card">
                <?php if ($p['foto']): ?>
                    <img src="assets/uploads/<?= e($p['foto']) ?>" alt="<?= e($p['nama']) ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/200x130?text=No+Foto" alt="<?= e($p['nama']) ?>">
                <?php endif; ?>
                <div class="populer-card-body">
                    <h4><?= e($p['nama']) ?></h4>
                    <p><?= e(ucfirst($p['kategori'])) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
