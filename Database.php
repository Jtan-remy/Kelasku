<?php
/**
 * Koneksi database singleton memakai PDO (PHP Data Objects).
 */
class Database
{
    private const HOST    = 'localhost';
    private const NAMA_DB = 'KelasKU';
    private const USER    = 'root';
    private const PASS    = ''; // default XAMPP kosong

    private static ?PDO $koneksi = null;

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO
    {
        if (self::$koneksi === null) {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::NAMA_DB . ';charset=utf8mb4';
            self::$koneksi = new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$koneksi;
    }
<?php