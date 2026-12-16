<?php
class Database
{
    protected $conn;

    // Whitelist identifiers because SQL table and column names cannot be bound as parameters.
    private const ALLOWED_TABLES = [
        'users' => ['id', 'nama', 'email', 'password_hash', 'role', 'created_at'],
        'kategori' => ['id', 'nama_kategori', 'slug', 'deskripsi', 'created_at'],
        'artikel' => ['id', 'judul', 'kategori_id', 'status', 'tag', 'isi', 'created_at', 'updated_at'],
        'data_barang' => ['id_barang', 'kategori', 'nama', 'deskripsi', 'harga_beli', 'harga_jual', 'stok', 'updated_at'],
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config['host'],
                $config['username'],
                $config['password'],
                $config['db_name']
            );
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new RuntimeException('Koneksi ke database latihan_oop gagal. Pastikan layanan MySQL aktif dan database sudah diimpor.');
        }
    }

    private function assertValidTable(string $table): void
    {
        if (!array_key_exists($table, self::ALLOWED_TABLES)) {
            throw new InvalidArgumentException('Nama tabel tidak terdaftar pada whitelist.');
        }
    }

    private function assertValidColumn(string $table, string $column): void
    {
        $this->assertValidTable($table);
        if (!in_array($column, self::ALLOWED_TABLES[$table], true)) {
            throw new InvalidArgumentException('Nama kolom tidak valid untuk tabel ' . $table . '.');
        }
    }

    private function inferParamType($value): string
    {
        if (is_int($value)) {
            return 'i';
        }
        if (is_float($value)) {
            return 'd';
        }
        return 's';
    }

    public function query(string $sql)
    {
        return $this->conn->query($sql);
    }

    public function get(string $table, ?string $whereCol = null, $whereVal = null): array
    {
        $this->assertValidTable($table);
        if ($whereCol === null) {
            $result = $this->conn->query("SELECT * FROM `{$table}`");
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        $this->assertValidColumn($table, $whereCol);
        $stmt = $this->conn->prepare("SELECT * FROM `{$table}` WHERE `{$whereCol}` = ?");
        $type = $this->inferParamType($whereVal);
        $stmt->bind_param($type, $whereVal);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function insert(string $table, array $data): int
    {
        $this->assertValidTable($table);
        if (empty($data)) {
            throw new InvalidArgumentException('Data insert tidak boleh kosong.');
        }

        $columns = [];
        $placeholders = [];
        $types = '';
        $values = [];

        foreach ($data as $col => $val) {
            $this->assertValidColumn($table, $col);
            $columns[] = "`{$col}`";
            $placeholders[] = '?';
            $types .= $this->inferParamType($val);
            $values[] = $val;
        }

        $sql = "INSERT INTO `{$table}` (" . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $insertId = (int)$this->conn->insert_id;
        $stmt->close();
        return $insertId;
    }

    public function update(string $table, array $data, string $whereCol, $whereVal): bool
    {
        $this->assertValidTable($table);
        $this->assertValidColumn($table, $whereCol);
        if (empty($data)) {
            throw new InvalidArgumentException('Data update tidak boleh kosong.');
        }

        $sets = [];
        $types = '';
        $values = [];

        foreach ($data as $col => $val) {
            $this->assertValidColumn($table, $col);
            $sets[] = "`{$col}` = ?";
            $types .= $this->inferParamType($val);
            $values[] = $val;
        }

        $types .= $this->inferParamType($whereVal);
        $values[] = $whereVal;

        $sql = "UPDATE `{$table}` SET " . implode(', ', $sets) . " WHERE `{$whereCol}` = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(string $table, string $whereCol, $whereVal): bool
    {
        $this->assertValidTable($table);
        $this->assertValidColumn($table, $whereCol);

        $stmt = $this->conn->prepare("DELETE FROM `{$table}` WHERE `{$whereCol}` = ?");
        $type = $this->inferParamType($whereVal);
        $stmt->bind_param($type, $whereVal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getAllUsers(): array
    {
        $result = $this->conn->query('SELECT id, nama, email, role, created_at FROM users ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById(int $id): ?array
    {
        $rows = $this->get('users', 'id', $id);
        return $rows[0] ?? null;
    }

    public function insertUser(string $nama, string $email, string $role = 'user', ?string $passwordHash = null): bool
    {
        if ($passwordHash === null || $passwordHash === '') {
            // Generate a non-guessable bcrypt hash so legacy Praktikum 10 exercises stay compatible with NOT NULL.
            $passwordHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        }
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateUser(int $id, string $nama, string $email, string $role): bool
    {
        return $this->update('users', [
            'nama' => $nama,
            'email' => $email,
            'role' => $role,
        ], 'id', $id);
    }

    public function updateUserPassword(int $id, string $passwordHash): bool
    {
        return $this->update('users', [
            'password_hash' => $passwordHash,
        ], 'id', $id);
    }

    public function updateUserRole(int $id, string $role): bool
    {
        if (!in_array($role, ['admin', 'user'], true)) {
            throw new InvalidArgumentException('Nilai role harus admin atau user.');
        }
        return $this->update('users', ['role' => $role], 'id', $id);
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, nama, email, password_hash, role, created_at FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user';
        $stmt = $this->conn->prepare(
            'INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getAllKategori(): array
    {
        $sql = 'SELECT k.id, k.nama_kategori, k.slug, k.deskripsi, k.created_at, COUNT(a.id) AS total_artikel '
            . 'FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id '
            . 'GROUP BY k.id ORDER BY k.nama_kategori ASC';
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriById(int $id): ?array
    {
        $rows = $this->get('kategori', 'id', $id);
        return $rows[0] ?? null;
    }

    public function getKategoriOptions(): array
    {
        $options = ['' => 'Pilih kategori'];
        foreach ($this->getAllKategori() as $kat) {
            $options[(string)$kat['id']] = $kat['nama_kategori'];
        }
        return $options;
    }

    public function insertKategori(string $nama, string $slug, string $deskripsi): int
    {
        return $this->insert('kategori', [
            'nama_kategori' => $nama,
            'slug' => $slug,
            'deskripsi' => $deskripsi,
        ]);
    }

    public function updateKategori(int $id, string $nama, string $slug, string $deskripsi): bool
    {
        return $this->update('kategori', [
            'nama_kategori' => $nama,
            'slug' => $slug,
            'deskripsi' => $deskripsi,
        ], 'id', $id);
    }

    public function deleteKategori(int $id): bool
    {
        return $this->delete('kategori', 'id', $id);
    }

    public function getAllArtikel(?int $kategoriId = null, string $keyword = ''): array
    {
        $sql = 'SELECT a.id, a.judul, a.kategori_id, k.nama_kategori, a.status, a.tag, a.isi, a.created_at, a.updated_at '
            . 'FROM artikel a INNER JOIN kategori k ON k.id = a.kategori_id WHERE 1=1';
        $types = '';
        $params = [];

        if ($kategoriId !== null && $kategoriId > 0) {
            $sql .= ' AND a.kategori_id = ?';
            $types .= 'i';
            $params[] = $kategoriId;
        }
        if ($keyword !== '') {
            $sql .= ' AND (a.judul LIKE ? OR a.tag LIKE ? OR a.isi LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'sss';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY a.id DESC';
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getArtikelById(int $id): ?array
    {
        $rows = $this->get('artikel', 'id', $id);
        return $rows[0] ?? null;
    }

    public function insertArtikel(string $judul, int $kategoriId, string $status, string $tag, string $isi): int
    {
        return $this->insert('artikel', [
            'judul' => $judul,
            'kategori_id' => $kategoriId,
            'status' => $status,
            'tag' => $tag,
            'isi' => $isi,
        ]);
    }

    public function updateArtikel(int $id, string $judul, int $kategoriId, string $status, string $tag, string $isi): bool
    {
        return $this->update('artikel', [
            'judul' => $judul,
            'kategori_id' => $kategoriId,
            'status' => $status,
            'tag' => $tag,
            'isi' => $isi,
        ], 'id', $id);
    }

    public function deleteArtikel(int $id): bool
    {
        return $this->delete('artikel', 'id', $id);
    }

    public function getAllArticles(?int $kategoriId = null, string $keyword = ''): array
    {
        $rows = $this->getAllArtikel($kategoriId, $keyword);
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['kategori_id'] = (int)$row['kategori_id'];
        }
        unset($row);
        return $rows;
    }

    public function getArticleByIdForApi(int $id): ?array
    {
        $sql = 'SELECT a.id, a.judul, a.kategori_id, k.nama_kategori, a.status, a.tag, a.isi, a.created_at, a.updated_at '
            . 'FROM artikel a INNER JOIN kategori k ON k.id = a.kategori_id WHERE a.id = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        $row['kategori_id'] = (int)$row['kategori_id'];
        return $row;
    }

    public function resolveDefaultKategoriId(): int
    {
        $result = $this->conn->query('SELECT id FROM kategori ORDER BY id ASC LIMIT 1');
        $row = $result->fetch_assoc();
        if (!$row) {
            throw new RuntimeException('Belum ada kategori tersedia.');
        }
        return (int)$row['id'];
    }

    public function updateArtikelPartial(int $id, array $fields): bool
    {
        $allowed = ['judul', 'kategori_id', 'status', 'tag', 'isi'];
        $clean = [];
        foreach ($fields as $key => $val) {
            if (in_array($key, $allowed, true)) {
                $clean[$key] = $val;
            }
        }
        if (empty($clean)) {
            throw new InvalidArgumentException('Tidak ada kolom valid untuk diperbarui.');
        }
        return $this->update('artikel', $clean, 'id', $id);
    }

    public function deleteArtikelReturningAffected(int $id): int
    {
        $stmt = $this->conn->prepare('DELETE FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $affected = (int)$stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function getAllBarang(string $kategori = '', string $keyword = ''): array
    {
        $sql = 'SELECT id_barang, kategori, nama, deskripsi, harga_beli, harga_jual, stok, updated_at FROM data_barang WHERE 1=1';
        $types = '';
        $params = [];

        if ($kategori !== '') {
            $sql .= ' AND kategori = ?';
            $types .= 's';
            $params[] = $kategori;
        }
        if ($keyword !== '') {
            $sql .= ' AND (nama LIKE ? OR deskripsi LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'ss';
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY id_barang DESC';
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getBarangById(int $id): ?array
    {
        $rows = $this->get('data_barang', 'id_barang', $id);
        return $rows[0] ?? null;
    }

    public function insertBarang(string $kategori, string $nama, string $deskripsi, int $hargaBeli, int $hargaJual, int $stok): int
    {
        return $this->insert('data_barang', [
            'kategori' => $kategori,
            'nama' => $nama,
            'deskripsi' => $deskripsi,
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'stok' => $stok,
        ]);
    }

    public function updateBarang(int $id, string $kategori, string $nama, string $deskripsi, int $hargaBeli, int $hargaJual, int $stok): bool
    {
        return $this->update('data_barang', [
            'kategori' => $kategori,
            'nama' => $nama,
            'deskripsi' => $deskripsi,
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'stok' => $stok,
        ], 'id_barang', $id);
    }

    public function deleteBarang(int $id): bool
    {
        return $this->delete('data_barang', 'id_barang', $id);
    }

    public function getCounts(): array
    {
        $counts = [
            'artikel' => 0,
            'kategori' => 0,
            'barang' => 0,
            'users' => 0,
        ];
        $queries = [
            'artikel' => 'SELECT COUNT(*) AS total FROM artikel',
            'kategori' => 'SELECT COUNT(*) AS total FROM kategori',
            'barang' => 'SELECT COUNT(*) AS total FROM data_barang',
            'users' => 'SELECT COUNT(*) AS total FROM users',
        ];
        foreach ($queries as $key => $sql) {
            $row = $this->conn->query($sql)->fetch_assoc();
            $counts[$key] = (int)($row['total'] ?? 0);
        }
        return $counts;
    }

    public function getServerInfo(): string
    {
        return $this->conn->server_info;
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
