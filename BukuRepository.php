<?php

declare(strict_types=1);

class BukuRepository
{
    private PDO $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, judul, penulis, tahun, created_at FROM buku ORDER BY id DESC');

        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, judul, penulis, tahun, created_at FROM buku WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(string $judul, string $penulis, int $tahun): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO buku (judul, penulis, tahun) VALUES (:judul, :penulis, :tahun)'
        );
        $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $judul, string $penulis, int $tahun): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE buku SET judul = :judul, penulis = :penulis, tahun = :tahun WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM buku WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
