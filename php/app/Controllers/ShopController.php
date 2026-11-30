<?php
declare(strict_types=1);
namespace FromTheFarm\Controllers;

use FromTheFarm\Models\Database;
use FromTheFarm\Models\Product;
use FromTheFarm\Models\Cart;
use FromTheFarm\Support\Money;
use FromTheFarm\Views\JsonView;
use InvalidArgumentException;
use JsonException;
use Throwable;

final class ShopController
{
    private static function integer($value, int $min, int $max): int
    {
        if (!is_int($value) || $value < $min || $value > $max) {
            throw new InvalidArgumentException('Use a whole-number quantity between 0 and 999.');
        }
        return $value;
    }

    private function state(Product $products, Cart $cart): array
    {
        $catalog = $products->all();
        $items = $cart->quantities($_SESSION['cart_id'] ?? null);
        return ['products' => $catalog, 'quantities' => (object)$items,
            'csrfToken' => $_SESSION['csrf'], 'totals' => Money::totals($catalog, $items)];
    }

    public function handle(): void
    {
        ini_set('display_errors', '0');
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
        session_start();
        try {
            if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $method = $_SERVER['REQUEST_METHOD'];
            if (!in_array($method, ['GET', 'POST'], true)) {
                header('Allow: GET, POST');
                JsonView::render(['error' => 'Method not allowed.'], 405);
                return;
            }
            $body = [];
            $action = '';
            $productId = null;
            $quantity = 0;
            if ($method === 'POST') {
                if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
                    JsonView::render(['error' => 'Send JSON data.'], 415);
                    return;
                }
                $body = json_decode(file_get_contents('php://input'), true, 16, JSON_THROW_ON_ERROR);
                if (!is_array($body)) throw new InvalidArgumentException('Invalid request.');
                if (!is_string($body['csrfToken'] ?? null) || !hash_equals($_SESSION['csrf'], $body['csrfToken'])) {
                    JsonView::render(['error' => 'Refresh the page before changing your cart.'], 403);
                    return;
                }
                $action = $body['action'] ?? '';
                if (!in_array($action, ['add', 'update', 'remove', 'checkout'], true)) {
                    throw new InvalidArgumentException('Unknown cart action.');
                }
                if ($action !== 'checkout') {
                    $productId = self::integer($body['productId'] ?? null, 1, PHP_INT_MAX);
                    $quantity = $action === 'remove' ? 0 : self::integer($body['quantity'] ?? null, $action === 'add' ? 1 : 0, 999);
                }
            }
            $pdo = Database::connect();
            $products = new Product($pdo);
            $cart = new Cart($pdo, $products);
            if ($method === 'POST') {
                $cartId = $cart->change($_SESSION['cart_id'] ?? null, $action, $productId, $quantity);
                if ($cartId !== null) $_SESSION['cart_id'] = $cartId;
            }
            JsonView::render($this->state($products, $cart));
        } catch (Throwable $error) {
            if ($error instanceof InvalidArgumentException || $error instanceof JsonException) {
                JsonView::render(['error' => $error->getMessage()], 400);
                return;
            }
            error_log('FromTheFarm database error: ' . $error->getMessage());
            JsonView::render(['error' => 'The shop database is unavailable. Start MySQL and import FromTheFarm.sql, then retry.'], 503);
        }
    }
}
