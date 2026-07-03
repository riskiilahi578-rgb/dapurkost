<?php
/**
 * Kumpulan fungsi bantu untuk operasi resep + login/register
 */

require_once __DIR__ . '/../config/database.php';

// ================= RESEP (CRUD) =================

// READ - cari resep dengan kata kunci, kategori, dan filter (praktis/tanpa_kompor/hemat)
function searchRecipes($keyword = '', $kategori = null, $filter = null)
{
    $db = getDB();
    $sql = "SELECT * FROM recipes WHERE 1=1";
    $params = [];

    if ($keyword) {
        $sql .= " AND nama LIKE ?";
        $params[] = '%' . $keyword . '%';
    }

    if ($kategori) {
        $sql .= " AND kategori = ?";
        $params[] = $kategori;
    }

    if ($filter === 'praktis') {
        $sql .= " AND waktu_menit IS NOT NULL AND waktu_menit <= 15";
    } elseif ($filter === 'tanpa_kompor') {
        $sql .= " AND tanpa_kompor = 1";
    } elseif ($filter === 'hemat') {
        $sql .= " AND biaya IS NOT NULL AND biaya <= 15000";
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// READ - ambil resep yang ditandai populer saja
function getPopularRecipes()
{
    $db = getDB();
    $stmt = $db->query("SELECT * FROM recipes WHERE populer = 1 ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

// READ - ambil satu resep berdasarkan id
function getRecipeById($id)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// CREATE - tambah resep baru
function createRecipe($nama, $kategori, $bahan, $langkah, $foto, $populer, $waktu, $porsi, $biaya, $tanpaKompor)
{
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO recipes (nama, kategori, bahan, langkah, foto, populer, waktu_menit, porsi, biaya, tanpa_kompor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$nama, $kategori, $bahan, $langkah, $foto, $populer, $waktu, $porsi, $biaya, $tanpaKompor]);
}

// UPDATE - perbarui resep
function updateRecipe($id, $nama, $kategori, $bahan, $langkah, $foto, $populer, $waktu, $porsi, $biaya, $tanpaKompor)
{
    $db = getDB();
    if ($foto) {
        // ada foto baru, ikut diupdate
        $stmt = $db->prepare("UPDATE recipes SET nama=?, kategori=?, bahan=?, langkah=?, foto=?, populer=?, waktu_menit=?, porsi=?, biaya=?, tanpa_kompor=? WHERE id=?");
        return $stmt->execute([$nama, $kategori, $bahan, $langkah, $foto, $populer, $waktu, $porsi, $biaya, $tanpaKompor, $id]);
    } else {
        // tidak ganti foto, foto lama tetap dipakai
        $stmt = $db->prepare("UPDATE recipes SET nama=?, kategori=?, bahan=?, langkah=?, populer=?, waktu_menit=?, porsi=?, biaya=?, tanpa_kompor=? WHERE id=?");
        return $stmt->execute([$nama, $kategori, $bahan, $langkah, $populer, $waktu, $porsi, $biaya, $tanpaKompor, $id]);
    }
}

// DELETE - hapus resep
function deleteRecipe($id)
{
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM recipes WHERE id = ?");
    return $stmt->execute([$id]);
}

// Simpan file foto yang diupload, kembalikan nama file atau null
function uploadFoto($file)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null; // tidak ada file yang diupload
    }

    $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ekstensi, $ekstensiDiizinkan)) {
        return null; // format file tidak didukung
    }

    $namaBaru = uniqid('resep_') . '.' . $ekstensi;
    $tujuan = __DIR__ . '/../assets/uploads/' . $namaBaru;

    if (move_uploaded_file($file['tmp_name'], $tujuan)) {
        return $namaBaru;
    }

    return null;
}

// Helper untuk escape output HTML dengan aman
function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// ================= AUTH (LOGIN & REGISTER) =================

// Cek apakah user sudah login
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Cek apakah user yang login adalah admin
function isAdmin()
{
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

// Kalau bukan admin, tendang ke halaman login
function requireAdmin()
{
    if (!isAdmin()) {
        $_SESSION['error'] = 'Hanya admin yang boleh mengakses halaman ini.';
        header('Location: login.php');
        exit;
    }
}

// Daftarkan user baru (role selalu 'user', bukan admin)
function registerUser($nama, $username, $password)
{
    $db = getDB();

    // cek username sudah dipakai atau belum
    $cek = $db->prepare("SELECT id FROM users WHERE username = ?");
    $cek->execute([$username]);
    if ($cek->fetch()) {
        return 'Username sudah dipakai, coba yang lain.';
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->execute([$nama, $username, $passwordHash]);

    return true; // berhasil
}

// Proses login untuk admin maupun user biasa
// Kalau role di database = admin, kode_unik WAJIB cocok
function loginUser($username, $password, $kodeUnik)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        return 'Username tidak ditemukan.';
    }

    if (!password_verify($password, $user['password'])) {
        return 'Password salah.';
    }

    // kalau akun ini admin, kode unik wajib diisi dan harus cocok
    if ($user['role'] === 'admin') {
        if ($kodeUnik === '' || $kodeUnik !== $user['kode_unik']) {
            return 'Kode unik admin salah atau belum diisi.';
        }
    }

    // login berhasil, simpan data ke session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    return true;
}

// ================= LIKE (SUKA) =================

// Tekan tombol suka: kalau sudah suka -> batal, kalau belum -> suka
function toggleLike($resepId, $userId)
{
    $db = getDB();
    $cek = $db->prepare("SELECT id FROM likes WHERE resep_id = ? AND user_id = ?");
    $cek->execute([$resepId, $userId]);
    $ada = $cek->fetch();

    if ($ada) {
        $stmt = $db->prepare("DELETE FROM likes WHERE id = ?");
        $stmt->execute([$ada['id']]);
    } else {
        $stmt = $db->prepare("INSERT INTO likes (resep_id, user_id) VALUES (?, ?)");
        $stmt->execute([$resepId, $userId]);
    }
}

// Hitung jumlah suka pada satu resep
function countLikes($resepId)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) AS jumlah FROM likes WHERE resep_id = ?");
    $stmt->execute([$resepId]);
    return (int) $stmt->fetch()['jumlah'];
}

// Cek apakah user tertentu sudah menyukai resep ini
function hasLiked($resepId, $userId)
{
    if (!$userId) {
        return false;
    }
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM likes WHERE resep_id = ? AND user_id = ?");
    $stmt->execute([$resepId, $userId]);
    return (bool) $stmt->fetch();
}

// ================= KOMENTAR =================

// Tambah komentar/tips baru pada resep
function addComment($resepId, $userId, $isi)
{
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO comments (resep_id, user_id, isi) VALUES (?, ?, ?)");
    return $stmt->execute([$resepId, $userId, $isi]);
}

// Ambil semua komentar pada satu resep, beserta nama pengirimnya
function getComments($resepId)
{
    $db = getDB();
    $stmt = $db->prepare("
        SELECT comments.*, users.nama AS nama_pengirim
        FROM comments
        JOIN users ON comments.user_id = users.id
        WHERE comments.resep_id = ?
        ORDER BY comments.created_at DESC
    ");
    $stmt->execute([$resepId]);
    return $stmt->fetchAll();
}

// ================= FAVORIT (BOOKMARK) =================

// Tekan tombol simpan: kalau sudah tersimpan -> hapus, kalau belum -> simpan
function toggleFavorite($resepId, $userId)
{
    $db = getDB();
    $cek = $db->prepare("SELECT id FROM favorites WHERE resep_id = ? AND user_id = ?");
    $cek->execute([$resepId, $userId]);
    $ada = $cek->fetch();

    if ($ada) {
        $stmt = $db->prepare("DELETE FROM favorites WHERE id = ?");
        $stmt->execute([$ada['id']]);
    } else {
        $stmt = $db->prepare("INSERT INTO favorites (resep_id, user_id) VALUES (?, ?)");
        $stmt->execute([$resepId, $userId]);
    }
}

// Cek apakah resep ini sudah difavoritkan oleh user tertentu
function isFavorited($resepId, $userId)
{
    if (!$userId) {
        return false;
    }
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM favorites WHERE resep_id = ? AND user_id = ?");
    $stmt->execute([$resepId, $userId]);
    return (bool) $stmt->fetch();
}

// Ambil semua resep favorit milik satu user
function getFavoritesByUser($userId)
{
    $db = getDB();
    $stmt = $db->prepare("
        SELECT recipes.*
        FROM favorites
        JOIN recipes ON favorites.resep_id = recipes.id
        WHERE favorites.user_id = ?
        ORDER BY favorites.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
