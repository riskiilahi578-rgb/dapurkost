
-- Tambah info waktu masak, porsi, biaya, dan tanpa kompor di resep
ALTER TABLE recipes ADD COLUMN waktu_menit INT DEFAULT NULL AFTER populer;
ALTER TABLE recipes ADD COLUMN porsi INT DEFAULT NULL AFTER waktu_menit;
ALTER TABLE recipes ADD COLUMN biaya INT DEFAULT NULL AFTER porsi;
ALTER TABLE recipes ADD COLUMN tanpa_kompor TINYINT(1) NOT NULL DEFAULT 0 AFTER biaya;

-- Tabel suka (like) dari user
CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resep_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (resep_id, user_id),
    FOREIGN KEY (resep_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel komentar / tips dari user
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resep_id INT NOT NULL,
    user_id INT NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resep_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel resep favorit / bookmark milik user
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resep_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (resep_id, user_id),
    FOREIGN KEY (resep_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
