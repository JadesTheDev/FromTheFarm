<?php
declare(strict_types=1);
namespace FromTheFarm\Models;

use PDO;
use FromTheFarm\Support\Money;

final class Product
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function all(): array
    {
        $rows = $this->pdo->query('SELECT ProductId, ProductName, Description, Price, Unit, StockQuantity, ImageFile FROM Products ORDER BY ProductId')->fetchAll();
        return array_map(static function (array $p): array {
            return ['id' => (int)$p['ProductId'], 'name' => $p['ProductName'],
                'description' => $p['Description'], 'unitPriceCents' => Money::cents($p['Price']),
                'unit' => $p['Unit'], 'stock' => (int)$p['StockQuantity'], 'imageFile' => $p['ImageFile']];
        }, $rows);
    }

    // Called inside Cart's transaction to validate stock against a locked row.
    public function lockedStock(int $id): ?int
    {
        $query = $this->pdo->prepare('SELECT StockQuantity FROM Products WHERE ProductId = ? FOR UPDATE');
        $query->execute([$id]);
        $row = $query->fetch();
        return $row === false ? null : (int)$row['StockQuantity'];
    }
}
