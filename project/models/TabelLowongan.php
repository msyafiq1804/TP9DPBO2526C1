<?php

class TabelLowongan extends DB implements KontrakModelLowongan {
    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],
            $row['judul_posisi'],
            $row['departemen'],
            $row['lokasi'],
            (int)$row['kuota'],
            $row['status']
        );
    }

    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY id DESC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, ['id' => $id]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judulPosisi, string $departemen, string $lokasi, int $kuota, string $status): bool {
        $query = "INSERT INTO lowongan (judul_posisi, departemen, lokasi, kuota, status) 
                  VALUES (:judul_posisi, :departemen, :lokasi, :kuota, :status)";
        $params = [
            'judul_posisi' => $judulPosisi,
            'departemen'   => $departemen,
            'lokasi'       => $lokasi,
            'kuota'        => $kuota,
            'status'       => $status
        ];
        return $this->executeQuery($query, $params);
    }

    public function updateLowongan(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, string $status): bool {
        $query = "UPDATE lowongan 
                  SET judul_posisi = :judul_posisi, departemen = :departemen, 
                      lokasi = :lokasi, kuota = :kuota, status = :status 
                  WHERE id = :id";
        $params = [
            'id'           => $id,
            'judul_posisi' => $judulPosisi,
            'departemen'   => $departemen,
            'lokasi'       => $lokasi,
            'kuota'        => $kuota,
            'status'       => $status
        ];
        return $this->executeQuery($query, $params);
    }

    public function deleteLowongan(int $id): bool {
        $query = "DELETE FROM lowongan WHERE id = :id";
        return $this->executeQuery($query, ['id' => $id]);
    }
}