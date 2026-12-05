<?php
declare(strict_types=1);

class PenggunaModel
{
    public const PERAN_VALID  = ['murid', 'guru', 'study_buddy', 'admin'];
    public const STATUS_VALID = ['AKTIF', 'MENUNGGU', 'NONAKTIF'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function cariById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pengguna WHERE id_pengguna = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $baris = $stmt->fetch();
        return $baris ?: null;
    }

    public function cariByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pengguna WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $baris = $stmt->fetch();
        return $baris ?: null;
    }

    public function emailTerdaftar(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM pengguna WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    /** Hanya murid yang langsung AKTIF; guru, study buddy, dan admin menunggu verifikasi. */
    public function statusAwal(string $peran): string
    {
        return $peran === 'murid' ? 'AKTIF' : 'MENUNGGU';
    }

    /**
     * Membuat akun + baris profil sesuai peran dalam satu transaksi.
     * Parameter $statusOverride dipakai jika admin menambah pengguna dengan status khusus.
     */
    public function daftar(
        string $nama,
        string $email,
        string $hashSandi,
        string $peran,
        ?string $statusOverride = null
    ): int {
        $status = $statusOverride ?? $this->statusAwal($peran);

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO pengguna (nama_lengkap, email, kata_sandi_hash, peran, status_akun)
                 VALUES (:nama, :email, :hash, :peran, :status)'
            );
            $stmt->execute([
                ':nama'   => $nama,
                ':email'  => $email,
                ':hash'   => $hashSandi,
                ':peran'  => $peran,
                ':status' => $status,
            ]);
            $idBaru = (int) $this->db->lastInsertId();

            switch ($peran) {
                case 'murid':
                    $this->db->prepare('INSERT INTO profil_murid (id_pengguna) VALUES (:id)')
                             ->execute([':id' => $idBaru]);
                    break;
                case 'guru':
                    $this->db->prepare('INSERT INTO profil_guru (id_pengguna) VALUES (:id)')
                             ->execute([':id' => $idBaru]);
                    break;
                case 'study_buddy':
                    $this->db->prepare(
                        'INSERT INTO profil_study_buddy (id_pengguna, nama_tampilan) VALUES (:id, :nama)'
                    )->execute([':id' => $idBaru, ':nama' => $nama]);
                    break;
            }

            $this->db->commit();
            return $idBaru;
        } catch (Throwable $err) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $err;
        }
    }

    public function hitungPerPeran(): array
    {
        $stmt = $this->db->query('SELECT peran, COUNT(*) AS total FROM pengguna GROUP BY peran');
        $hasil = ['murid' => 0, 'guru' => 0, 'study_buddy' => 0, 'admin' => 0];
        foreach ($stmt->fetchAll() as $baris) {
            if (isset($hasil[$baris['peran']])) {
                $hasil[$baris['peran']] = (int) $baris['total'];
            }
        }
        return $hasil;
    }

    public function hitungFilter(array $filter): int
    {
        [$whereSql, $params] = $this->bangunWhereFilter($filter);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pengguna {$whereSql}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function daftarFilter(array $filter, int $limit, int $offset): array
    {
        [$whereSql, $params] = $this->bangunWhereFilter($filter);
        $sql = "SELECT id_pengguna, nama_lengkap, email, peran, status_akun, dibuat_pada
                FROM pengguna {$whereSql}
                ORDER BY dibuat_pada DESC, id_pengguna DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function ubahStatus(int $idPengguna, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pengguna SET status_akun = :status WHERE id_pengguna = :id'
        );
        return $stmt->execute([
            ':status' => $status,
            ':id'     => $idPengguna,
        ]);
    }

    private function bangunWhereFilter(array $filter): array
    {
        $kondisi = [];
        $params  = [];

        if (!empty($filter['q'])) {
            // Nama placeholder harus unik: PDO native prepare (EMULATE_PREPARES = false) menolak nama ganda
            $kondisi[]      = '(nama_lengkap LIKE :q1 OR email LIKE :q2)';
            $kata           = '%' . addcslashes((string) $filter['q'], '%_\\') . '%';
            $params[':q1']  = $kata;
            $params[':q2']  = $kata;
        }
        if (!empty($filter['peran'])) {
            $kondisi[]        = 'peran = :peran';
            $params[':peran'] = $filter['peran'];
        }
        if (!empty($filter['status'])) {
            $kondisi[]         = 'status_akun = :status';
            $params[':status'] = $filter['status'];
        }

        $whereSql = $kondisi ? ('WHERE ' . implode(' AND ', $kondisi)) : '';
        return [$whereSql, $params];
    }

    public function profilMurid(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.nama_lengkap, p.email, pm.jenjang_kelas, pm.universitas_tujuan, pm.streak_belajar
             FROM pengguna p JOIN profil_murid pm ON pm.id_pengguna = p.id_pengguna
             WHERE p.id_pengguna = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function ubahProfilMurid(int $id, string $jenjang, ?string $universitas): void
    {
        $this->db->prepare(
            'UPDATE profil_murid SET jenjang_kelas = :jenjang, universitas_tujuan = :univ WHERE id_pengguna = :id'
        )->execute([':jenjang' => $jenjang, ':univ' => $universitas, ':id' => $id]);
    }

    public function setStreakMurid(int $id, int $nilai): void
    {
        $this->db->prepare('UPDATE profil_murid SET streak_belajar = :n WHERE id_pengguna = :id')
                 ->execute([':n' => $nilai, ':id' => $id]);
    }
}