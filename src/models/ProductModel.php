<?php

class ProductModel
{
    public function all(): array
    {
        $db = Database::connection();
        $result = $db->query('SELECT id, sku, product_name, product_description, product_qty, product_price, created_at FROM products ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id, sku, product_name, product_description, product_qty, product_price, created_at FROM products WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc() ?: null;
        $stmt->close();

        return $product;
    }

    public function create(string $sku, string $name, string $description, int $qty, int $price): int
    {
        $db = Database::connection();
        $stmt = $db->prepare('INSERT INTO products (sku, product_name, product_description, product_price, product_qty) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssii', $sku, $name, $description, $price, $qty);
        $stmt->execute();
        $stmt->close();

        return (int) $db->insert_id;
    }

    public function update(int $id, string $sku, string $name, string $description, int $qty, int $price): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('UPDATE products SET sku = ?, product_name = ?, product_description = ?, product_qty = ?, product_price = ? WHERE id = ?');
        $stmt->bind_param('sssiii', $sku, $name, $description, $qty, $price, $id);
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();

        return $updated;
    }

    public function delete(int $id): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }
}
