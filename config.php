<?php
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

set_exception_handler(function ($ex) {
    error_log($ex->getMessage());
    while (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code(500);
    die('Terjadi kesalahan pada server atau database. Pastikan MySQL aktif dan database autowashdb tersedia.');
});

class Database
{
    private $db;

    public function __construct()
    {
        $servername = 'localhost';
        $username   = 'root';
        $password   = '';
        $dbname     = 'autowashdb';
        $port       = '3306';
        $this->db = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+07:00'",
        ]);
    }

    private function where($where)
    {
        if (!$where) {
            return ['', []];
        }
        $bagian = [];
        foreach (array_keys($where) as $kolom) {
            $bagian[] = "`$kolom` = ?";
        }
        return [' WHERE ' . implode(' AND ', $bagian), array_values($where)];
    }

    public function show($table)
    {
        return $this->db->query("SELECT * FROM `$table`")->fetchAll();
    }

    public function getWhere($table, $where)
    {
        list($w, $v) = $this->where($where);
        $s = $this->db->prepare("SELECT * FROM `$table`$w");
        $s->execute($v);
        return $s->fetchAll();
    }

    public function get($table, $where)
    {
        list($w, $v) = $this->where($where);
        $s = $this->db->prepare("SELECT * FROM `$table`$w LIMIT 1");
        $s->execute($v);
        return $s->fetch();
    }

    public function insert($table, $data)
    {
        $kolom = '`' . implode('`,`', array_keys($data)) . '`';
        $tanda = implode(',', array_fill(0, count($data), '?'));
        $s = $this->db->prepare("INSERT INTO `$table` ($kolom) VALUES ($tanda)");
        $s->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function save($table, $data, $where)
    {
        $set = [];
        foreach (array_keys($data) as $kolom) {
            $set[] = "`$kolom` = ?";
        }
        list($w, $v) = $this->where($where);
        $s = $this->db->prepare("UPDATE `$table` SET " . implode(',', $set) . $w);
        $s->execute(array_merge(array_values($data), $v));
        return $s->rowCount();
    }

    public function del($table, $where)
    {
        list($w, $v) = $this->where($where);
        $s = $this->db->prepare("DELETE FROM `$table`$w");
        $s->execute($v);
        return $s->rowCount();
    }

    public function sql($sql, $params = [])
    {
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }

    public function begin()    { $this->db->beginTransaction(); }
    public function commit()   { $this->db->commit(); }
    public function rollback() { if ($this->db->inTransaction()) { $this->db->rollBack(); } }
}

function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function tgl($tanggal)
{
    return $tanggal ? date('d/m/Y', strtotime($tanggal)) : '-';
}

function csrf_input()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_check()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            http_response_code(403);
            die('Permintaan tidak valid (token CSRF salah). Kembali dan muat ulang halaman.');
        }
    }
}

function flash($jenis, $pesan)
{
    $_SESSION['flash'] = ['jenis' => $jenis, 'pesan' => $pesan];
}

function ambil_flash()
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function badge($teks)
{
    $warna = [
        'Menunggu' => 'warning', 'Dikonfirmasi' => 'info', 'Diproses' => 'primary',
        'Selesai' => 'success', 'Dibatalkan' => 'danger',
        'Belum Bayar' => 'secondary', 'Lunas' => 'success',
    ];
    return '<span class="badge text-bg-' . ($warna[$teks] ?? 'secondary') . '">' . e($teks) . '</span>';
}

function kode_pemesanan($db)
{
    do {
        $kode = 'AW-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    } while ($db->get('pemesanan', ['kode_pemesanan' => $kode]));
    return $kode;
}

function valid_format($nilai, $format)
{
    $d = DateTime::createFromFormat($format, (string)$nilai);
    return $d && $d->format($format) === $nilai;
}
