<?php
// core/Model.php

abstract class Model {
    protected PDO    $db;
    protected string $table  = '';
    protected string $pk     = 'id';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ── Generic finders ──────────────────────────────────────────────────────
    public function find(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE `{$this->pk}` = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findAll(string $where = '', array $binds = [], string $order = ''): array {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($where) $sql .= " WHERE $where";
        if ($order) $sql .= " ORDER BY $order";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        return $stmt->fetchAll();
    }

    public function findOne(string $where, array $binds = []): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE $where LIMIT 1"
        );
        $stmt->execute($binds);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ── Count ────────────────────────────────────────────────────────────────
    public function count(string $where = '', array $binds = []): int {
        $sql = "SELECT COUNT(*) FROM `{$this->table}`";
        if ($where) $sql .= " WHERE $where";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        return (int) $stmt->fetchColumn();
    }

    // ── Insert ───────────────────────────────────────────────────────────────
    public function insert(array $data): int {
        $cols        = implode(', ', array_map(fn($c) => "`$c`", array_keys($data)));
        $placeholders= implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO `{$this->table}` ($cols) VALUES ($placeholders)"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    // ── Update ───────────────────────────────────────────────────────────────
    public function update(int $id, array $data): bool {
        $set  = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE `{$this->table}` SET $set WHERE `{$this->pk}` = ?"
        );
        return $stmt->execute([...array_values($data), $id]);
    }

    // ── Delete ───────────────────────────────────────────────────────────────
    public function delete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM `{$this->table}` WHERE `{$this->pk}` = ?"
        );
        return $stmt->execute([$id]);
    }

    // ── Raw query ────────────────────────────────────────────────────────────
    protected function query(string $sql, array $binds = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        return $stmt->fetchAll();
    }

    protected function queryOne(string $sql, array $binds = []): ?array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    protected function queryScalar(string $sql, array $binds = []): mixed {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        return $stmt->fetchColumn();
    }

    // ── Transactions ─────────────────────────────────────────────────────────
    protected function transaction(callable $callback): mixed {
        $this->db->beginTransaction();
        try {
            $result = $callback($this->db);
            $this->db->commit();
            return $result;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ── Paginate ─────────────────────────────────────────────────────────────
    public function paginate(
        int    $limit,
        int    $offset,
        string $where  = '',
        array  $binds  = [],
        string $order  = ''
    ): array {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($where) $sql .= " WHERE $where";
        if ($order) $sql .= " ORDER BY $order";
        $sql .= " LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([...$binds, $limit, $offset]);
        return $stmt->fetchAll();
    }
}
