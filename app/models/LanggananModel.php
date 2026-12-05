<?php
class LanggananModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function daftarPaket(): array
    {
        return $this->db->query('SELECT * FROM paket_langganan ORDER BY harga ASC, id_paket ASC')->fetchAll();
    }

    /**
     * Paket yang sedang berlaku: transaksi BERHASIL yang belum kedaluwarsa,
     * atau paket gratis bila tidak ada.
     * @return array{paket: array, berlaku_hingga: ?string, berbayar: bool}
     */
    public function paketAktifMurid(int $idMurid): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, DATE_ADD(t.dibayar_pada, INTERVAL p.durasi_hari DAY) AS berlaku_hingga
             FROM transaksi t
             JOIN paket_langganan p ON p.id_paket = t.id_paket
             WHERE t.id_murid = :id AND t.status_pembayaran = 'BERHASIL' AND t.dibayar_pada IS NOT NULL
               AND DATE_ADD(t.dibayar_pada, INTERVAL p.durasi_hari DAY) >= NOW()
             ORDER BY p.batas_pendampingan_mingguan DESC, t.dibayar_pada DESC
             LIMIT 1"
        );
        $stmt->execute([':id' => $idMurid]);
        $baris = $stmt->fetch();

        if ($baris) {
            return ['paket' => $baris, 'berlaku_hingga' => $baris['berlaku_hingga'], 'berbayar' => (float) $baris['harga'] > 0];
        }

        $gratis = $this->db->query('SELECT * FROM paket_langganan WHERE harga = 0 ORDER BY id_paket ASC LIMIT 1')->fetch();
        if (!$gratis) {
            $gratis = [
                'id_paket' => 0, 'nama_paket' => 'Tanpa paket', 'harga' => '0.00',
                'durasi_hari' => 0, 'batas_pendampingan_mingguan' => 0,
            ];
        }
        return ['paket' => $gratis, 'berlaku_hingga' => null, 'berbayar' => false];
    }

    public const METODE = [
        'BCA Virtual Account'     => ['jenis' => 'va',     'prefiks' => '39881'],
        'Mandiri Virtual Account' => ['jenis' => 'va',     'prefiks' => '88608'],
        'BNI Virtual Account'     => ['jenis' => 'va',     'prefiks' => '8808'],
        'GoPay'                   => ['jenis' => 'ewallet', 'prefiks' => ''],
        'OVO'                     => ['jenis' => 'ewallet', 'prefiks' => ''],
        'DANA'                    => ['jenis' => 'ewallet', 'prefiks' => ''],
        'QRIS'                    => ['jenis' => 'qris',   'prefiks' => ''],
    ];

    public function paketById(int $idPaket): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM paket_langganan WHERE id_paket = :id LIMIT 1');
        $stmt->execute([':id' => $idPaket]);
        return $stmt->fetch() ?: null;
    }

    /** Transaksi MENUNGGU milik murid untuk paket tertentu (agar tidak membuat tagihan ganda). */
    public function transaksiMenungguPaket(int $idMurid, int $idPaket): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM transaksi WHERE id_murid = :murid AND id_paket = :paket AND status_pembayaran = 'MENUNGGU'
             ORDER BY id_transaksi DESC LIMIT 1"
        );
        $stmt->execute([':murid' => $idMurid, ':paket' => $idPaket]);
        return $stmt->fetch() ?: null;
    }

    /** Nominal diambil dari harga paket saat ini, bukan dari input pengguna. */
    public function buatTransaksi(int $idMurid, array $paket, string $metode): int
    {
        if (!isset(self::METODE[$metode])) {
            throw new InvalidArgumentException('Metode pembayaran tidak valid.');
        }
        $this->db->prepare(
            "INSERT INTO transaksi (id_murid, id_paket, nominal, metode_pembayaran, status_pembayaran)
             VALUES (:murid, :paket, :nominal, :metode, 'MENUNGGU')"
        )->execute([
            ':murid' => $idMurid, ':paket' => (int) $paket['id_paket'],
            ':nominal' => $paket['harga'], ':metode' => $metode,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Transaksi beserta data paketnya; hanya milik murid yang bersangkutan. */
    public function transaksiMilik(int $idTransaksi, int $idMurid): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nama_paket, p.durasi_hari, p.batas_pendampingan_mingguan
             FROM transaksi t JOIN paket_langganan p ON p.id_paket = t.id_paket
             WHERE t.id_transaksi = :id AND t.id_murid = :murid LIMIT 1'
        );
        $stmt->execute([':id' => $idTransaksi, ':murid' => $idMurid]);
        return $stmt->fetch() ?: null;
    }

    /** MENUNGGU -> BERHASIL. false bila status sudah berubah (mis. diklik dua kali). */
    public function tandaiBerhasil(int $idTransaksi, int $idMurid): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE transaksi SET status_pembayaran = 'BERHASIL', dibayar_pada = NOW()
             WHERE id_transaksi = :id AND id_murid = :murid AND status_pembayaran = 'MENUNGGU'"
        );
        $stmt->execute([':id' => $idTransaksi, ':murid' => $idMurid]);
        return $stmt->rowCount() > 0;
    }

    /** MENUNGGU -> GAGAL (dibatalkan murid). */
    public function batalkan(int $idTransaksi, int $idMurid): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE transaksi SET status_pembayaran = 'GAGAL'
             WHERE id_transaksi = :id AND id_murid = :murid AND status_pembayaran = 'MENUNGGU'"
        );
        $stmt->execute([':id' => $idTransaksi, ':murid' => $idMurid]);
        return $stmt->rowCount() > 0;
    }

    public function riwayatTransaksi(int $idMurid, int $batas = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_transaksi, t.id_paket, t.nominal, t.metode_pembayaran, t.status_pembayaran, t.dibayar_pada, p.nama_paket
             FROM transaksi t JOIN paket_langganan p ON p.id_paket = t.id_paket
             WHERE t.id_murid = :id ORDER BY t.id_transaksi DESC LIMIT :batas'
        );
        $stmt->bindValue(':id', $idMurid, PDO::PARAM_INT);
        $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}