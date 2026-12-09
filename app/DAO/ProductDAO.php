<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class ProductDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function findActiveById(string $id): ?array
    {
        $statement = $this->connection->prepare('SELECT id, stock_quantity FROM products WHERE id = :id AND is_active = 1 LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findActiveBySlug(string $slug): ?array
    {
        $statement = $this->connection->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON c.id = p.category_id WHERE p.slug = :slug AND p.is_active = 1 LIMIT 1');
        $statement->execute(['slug' => $slug]);
        return $statement->fetch() ?: null;
    }

    public function findActiveByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        [$placeholders, $params] = $this->buildIdParameters($ids);
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1 AND p.id IN (' . implode(', ', $placeholders) . ')';
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        $products = [];
        foreach ($statement->fetchAll() as $product) {
            $products[$product['id']] = $product;
        }
        return $products;
    }

    public function findInventoryForUpdate(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        [$placeholders, $params] = $this->buildIdParameters($ids);
        $sql = 'SELECT id, name, slug, price, stock_quantity FROM products
                WHERE is_active = 1 AND id IN (' . implode(', ', $placeholders) . ') FOR UPDATE';
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        $products = [];
        foreach ($statement->fetchAll() as $product) {
            $products[$product['id']] = $product;
        }
        return $products;
    }

    public function findCatalog(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        [$where, $params] = $this->buildCatalogConditions($filters);
        $orderBy = match ($filters['sort'] ?? 'popular') {
            'price-low' => 'p.price ASC, p.name ASC',
            'price-high' => 'p.price DESC, p.name ASC',
            'newest' => 'p.is_new DESC, p.created_at DESC, p.name ASC',
            default => 'p.popularity DESC, p.name ASC',
        };
        $limit = min(1000, max(1, $limit));
        $offset = max(0, $offset);
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON c.id = p.category_id WHERE $where ORDER BY $orderBy LIMIT $limit OFFSET $offset";
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function countCatalog(array $filters = []): int
    {
        [$where, $params] = $this->buildCatalogConditions($filters);
        $statement = $this->connection->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE $where");
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public function findRelated(array $product, int $limit = 4): array
    {
        $limit = max(1, min(8, $limit));
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1 AND p.id <> :id
                ORDER BY (p.category_id = :category_id) DESC, p.popularity DESC LIMIT ' . $limit;
        $statement = $this->connection->prepare($sql);
        $statement->execute(['id' => $product['id'], 'category_id' => $product['category_id']]);
        return $statement->fetchAll();
    }

    public function findMaxActivePrice(): int
    {
        return (int) $this->connection->query('SELECT COALESCE(MAX(price), 3000000) FROM products WHERE is_active = 1')->fetchColumn();
    }

    public function decrementStock(string $id, int $quantity): bool
    {
        $statement = $this->connection->prepare('UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE id = :id AND stock_quantity >= :check_quantity');
        $statement->execute(['quantity' => $quantity, 'id' => $id, 'check_quantity' => $quantity]);
        return $statement->rowCount() === 1;
    }

    public function upsertProduct(array $product): void
    {
        $sql = <<<'SQL'
            INSERT INTO products (
                id, slug, name, category_id, brand, price, compare_at, popularity, is_new,
                tag, short_description, description, image_url, image_alt, gallery_json, specs_json, is_active
            ) VALUES (
                :id, :slug, :name, :category_id, :brand, :price, :compare_at, :popularity, :is_new,
                :tag, :short_description, :description, :image_url, :image_alt, :gallery_json, :specs_json, 1
            )
            ON DUPLICATE KEY UPDATE
                slug = VALUES(slug), name = VALUES(name), category_id = VALUES(category_id), brand = VALUES(brand),
                price = VALUES(price), compare_at = VALUES(compare_at), popularity = VALUES(popularity), is_new = VALUES(is_new),
                tag = VALUES(tag), short_description = VALUES(short_description), description = VALUES(description),
                image_url = VALUES(image_url), image_alt = VALUES(image_alt), gallery_json = VALUES(gallery_json),
                specs_json = VALUES(specs_json), is_active = 1
            SQL;
        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'id' => $product['id'],
            'slug' => $product['slug'],
            'name' => $product['name'],
            'category_id' => $product['category'],
            'brand' => $product['brand'],
            'price' => $product['price'],
            'compare_at' => $product['compareAt'],
            'popularity' => $product['rank'],
            'is_new' => $product['isNew'] ? 1 : 0,
            'tag' => $product['tag'],
            'short_description' => $product['short'],
            'description' => $product['description'],
            'image_url' => $product['image'],
            'image_alt' => $product['alt'],
            'gallery_json' => json_encode($product['gallery'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'specs_json' => json_encode($product['specs'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
    }

    private function buildCatalogConditions(array $filters): array
    {
        $conditions = ['p.is_active = 1'];
        $params = [];
        $query = trim((string) ($filters['q'] ?? ''));
        if ($query !== '') {
            $conditions[] = '(p.name LIKE :query_name OR p.short_description LIKE :query_short OR p.description LIKE :query_description OR c.name LIKE :query_category OR p.brand LIKE :query_brand)';
            $like = '%' . $query . '%';
            $params += ['query_name' => $like, 'query_short' => $like, 'query_description' => $like, 'query_category' => $like, 'query_brand' => $like];
        }
        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $conditions[] = 'c.slug = :category';
            $params['category'] = $category;
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
            $conditions[] = 'p.price <= :max_price';
            $params['max_price'] = max(0, min(100000000, (float) $filters['max_price']));
        }
        return [implode(' AND ', $conditions), $params];
    }

    private function buildIdParameters(array $ids): array
    {
        $placeholders = [];
        $params = [];
        foreach (array_values($ids) as $index => $id) {
            $placeholder = ':id' . $index;
            $placeholders[] = $placeholder;
            $params['id' . $index] = (string) $id;
        }
        return [$placeholders, $params];
    }
}
