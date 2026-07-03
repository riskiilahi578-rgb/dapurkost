<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

$kategori = $_GET['kategori'] ?? '';
$cari = trim($_GET['cari'] ?? '');
$filter = $_GET['filter'] ?? '';

$recipes = searchRecipes($cari, $kategori ?: null, $filter ?: null);
$populer = getPopularRecipes();
$userId = $_SESSION['user_id'] ?? null;

require __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1>Hai anak kost! 👋</h1>
    <p>Hari ini mau masak apa? Yuk cari resep gampang dan hemat di bawah ini.</p>
</div>

<div class="tabs">
    <a href="index.php" class="tab active">Halaman Awal</a>
    <a href="populer.php" class="tab">Populer</a>
</div>

<?php if (!empty($populer)): ?>
    <div class="populer-section">
        <div class="flex-between">
            <h2>🔥 Resep Populer</h2>
            <a href="populer.php" class="lihat-semua">Lihat semua &rarr;</a>
        </div>
        <div class="populer-grid">
            <?php foreach (array_slice($populer, 0, 3) as $p): ?>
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
    </div>
<?php endif; ?>

<div class="flex-between">
    <h1>Daftar Resep</h1>
    <?php if (isAdmin()): ?>
        <a href="create.php" class="btn btn-primary">+ Tambah Resep</a>
    <?php endif; ?>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="cari" placeholder="Cari nama resep..." value="<?= e($cari) ?>">
    <select name="kategori" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        <option value="makanan" <?= $kategori === 'makanan' ? 'selected' : '' ?>>Makanan</option>
        <option value="minuman" <?= $kategori === 'minuman' ? 'selected' : '' ?>>Minuman</option>
    </select>
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<div class="tag-filter">
    <a href="index.php" class="tag-btn <?= $filter === '' ? 'active' : '' ?>">Semua</a>
    <a href="?filter=praktis&kategori=<?= e($kategori) ?>&cari=<?= e($cari) ?>" class="tag-btn <?= $filter === 'praktis' ? 'active' : '' ?>">⏱️ Praktis (&le;15 menit)</a>
    <a href="?filter=tanpa_kompor&kategori=<?= e($kategori) ?>&cari=<?= e($cari) ?>" class="tag-btn <?= $filter === 'tanpa_kompor' ? 'active' : '' ?>">🔌 Tanpa Kompor</a>
    <a href="?filter=hemat&kategori=<?= e($kategori) ?>&cari=<?= e($cari) ?>" class="tag-btn <?= $filter === 'hemat' ? 'active' : '' ?>">💰 Budget Hemat</a>
</div>

<?php if (empty($recipes)): ?>
    <div class="empty-state">Resep tidak ditemukan. Coba kata kunci atau filter lain ya.</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($recipes as $r): ?>
            <div class="card">
                <?php if ($r['foto']): ?>
                    <img class="card-foto" src="assets/uploads/<?= e($r['foto']) ?>" alt="<?= e($r['nama']) ?>">
                <?php else: ?>
                    <div class="card-foto-kosong">Belum ada foto</div>
                <?php endif; ?>

                <span class="badge"><?= e(ucfirst($r['kategori'])) ?></span>
                <?php if ($r['populer']): ?>
                    <span class="badge badge-populer">Populer</span>
                <?php endif; ?>

                <h3><?= e($r['nama']) ?></h3>

                <div class="meta-info">
                    <?php if ($r['waktu_menit']): ?><span>⏱️ <?= (int)$r['waktu_menit'] ?> menit</span><?php endif; ?>
                    <?php if ($r['porsi']): ?><span>🍽️ <?= (int)$r['porsi'] ?> porsi</span><?php endif; ?>
                    <?php if ($r['biaya']): ?><span>💰 ±Rp<?= number_format((int)$r['biaya'], 0, ',', '.') ?></span><?php endif; ?>
                    <span>❤️ <?= countLikes($r['id']) ?></span>
                </div>

                <p><?= e($r['bahan']) ?></p>

                <div class="card-actions">
                    <a href="show.php?id=<?= $r['id'] ?>" class="btn btn-secondary">Lihat</a>
                    <?php if (isAdmin()): ?>
                        <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning">Edit</a>
                        <form method="POST" action="delete.php" onsubmit="return confirm('Hapus resep ini?')">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

