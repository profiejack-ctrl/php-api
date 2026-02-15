<?php

class UserModel
{
    public function all(): array
    {
        $db = Database::connection();
        $result = $db->query('SELECT id, name FROM users ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id, name FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->bind_result($userId, $name);

        if ($stmt->fetch()) {
            $stmt->close();
            return [
                'id' => (int) $userId,
                'name' => $name,
            ];
        }

        $stmt->close();
        return null;
    }

    public function create(string $name): int
    {
        $db = Database::connection();
        $stmt = $db->prepare('INSERT INTO users (name) VALUES (?)');
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $stmt->close();

        return (int) $db->insert_id;
    }

    public function update(int $id, string $name): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('UPDATE users SET name = ? WHERE id = ?');
        $stmt->bind_param('si', $name, $id);
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();

        return $updated;
    }

    public function delete(int $id): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }
}
