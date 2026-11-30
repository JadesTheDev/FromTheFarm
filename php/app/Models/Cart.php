<?php
declare(strict_types=1);
namespace FromTheFarm\Models;

use PDO;
use InvalidArgumentException;
use Throwable;

final class Cart
{
    private PDO $pdo;
    private Product $products;
    public function __construct(PDO $pdo, Product $products)
    {
        $this->pdo = $pdo;
        $this->products = $products;
    }

    public function quantities(?int $cartId): array
    {
        if ($cartId === null) return [];
        $query = $this->pdo->prepare('SELECT ProductId, Quantity FROM CartItems WHERE CartId = ? ORDER BY ProductId');
        $query->execute([$cartId]);
        $items = [];
        foreach ($query->fetchAll() as $row) $items[(int)$row['ProductId']] = (int)$row['Quantity'];
        return $items;
    }

    // The controller supplies the session-owned ID; this model never reads HTTP/session data.
    // Return a newly created ID only after commit, so a rollback cannot leave a stale session.
    public function change(?int $cartId, string $action, ?int $productId, int $quantity): ?int
    {
        $this->pdo->beginTransaction();
        try {
            if ($action === 'checkout') {
                if ($cartId !== null) {
                    $query = $this->pdo->prepare('DELETE FROM CartItems WHERE CartId = ?');
                    $query->execute([$cartId]);
                }
            } else {
                $stock = $this->products->lockedStock($productId);
                if ($stock === null) throw new InvalidArgumentException('Product not found.');
                if ($cartId === null && $quantity > 0) {
                    $this->pdo->exec('INSERT INTO Carts () VALUES ()');
                    $cartId = (int)$this->pdo->lastInsertId();
                }
                if ($cartId !== null) {
                    $query = $this->pdo->prepare('SELECT Quantity FROM CartItems WHERE CartId = ? AND ProductId = ? FOR UPDATE');
                    $query->execute([$cartId, $productId]);
                    $old = $query->fetchColumn();
                    if ($action === 'add') $quantity += $old === false ? 0 : (int)$old;
                    if ($quantity > min(999, $stock)) throw new InvalidArgumentException('That quantity exceeds the available stock.');
                    if ($quantity === 0) {
                        $query = $this->pdo->prepare('DELETE FROM CartItems WHERE CartId = ? AND ProductId = ?');
                        $query->execute([$cartId, $productId]);
                    } elseif ($old === false) {
                        $query = $this->pdo->prepare('INSERT INTO CartItems (CartId, ProductId, Quantity) VALUES (?, ?, ?)');
                        $query->execute([$cartId, $productId, $quantity]);
                    } else {
                        $query = $this->pdo->prepare('UPDATE CartItems SET Quantity = ? WHERE CartId = ? AND ProductId = ?');
                        $query->execute([$quantity, $cartId, $productId]);
                    }
                }
            }
            $this->pdo->commit();
            return $cartId;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }
}
