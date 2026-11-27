<?php

class TabelKandidat extends DB implements KontrakModel {
    private function mapRowToKandidat(array $row): Kandidat {
        return new Kandidat(
            (int)$row['id'],
            $row['nama'],
            $row['posisi'],
            $row['domisili'],
            (int)$row['skorTes'],
            (int)$row['pengalamanTahun']
        );
    }

    public function getAllKandidat(): array {
        $query = "SELECT * FROM kandidat ORDER BY skorTes DESC, id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToKandidat($row);
        }
        return $list;
    }

    public function getKandidatById(int $id): ?Kandidat {
        $query = "SELECT * FROM kandidat WHERE id = :id LIMIT 1";
        $this->executeQuery($query, ['id' => $id]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToKandidat($rows[0]);
    }

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): bool {
        $query = "INSERT INTO kandidat (nama, posisi, domisili, skorTes, pengalamanTahun) 
                  VALUES (:nama, :posisi, :domisili, :skorTes, :pengalamanTahun)";
        $params = [
            'nama'            => $nama,
            'posisi'          => $posisi,
            'domisili'        => $domisili,
            'skorTes'         => $skorTes,
            'pengalamanTahun' => $pengalamanTahun
        ];
        return $this->executeQuery($query, $params);
    }

    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): bool {
        $query = "UPDATE kandidat 
                  SET nama = :nama, posisi = :posisi, domisili = :domisili, 
                      skorTes = :skorTes, pengalamanTahun = :pengalamanTahun 
                  WHERE id = :id";
        $params = [
            'id'              => $id,
            'nama'            => $nama,
            'posisi'          => $posisi,
            'domisili'        => $domisili,
            'skorTes'         => $skorTes,
            'pengalamanTahun' => $pengalamanTahun
        ];
        return $this->executeQuery($query, $params);
    }

    public function deleteKandidat(int $id): bool {
        $query = "DELETE FROM kandidat WHERE id = :id";
        return $this->executeQuery($query, ['id' => $id]);
    }
}