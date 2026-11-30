<?php
declare(strict_types=1);
namespace App\Infrastructure;

use App\Adapters\Http\{AdminController, AuthController, CartController, CatalogController, FavoriteController, OrderController, Router};
use App\Adapters\Storage\{PdoCartStorage, PdoCategoryStorage, PdoFavoriteStorage, PdoOrderStorage, PdoProductStorage, PdoReportStorage, PdoUserStorage, PhpPasswordHasher};
use App\UseCases\{AddToCart, AddToFavorites, ChangeCartQuantity, ChangeOrderStatus, CreateProduct, GetAllOrders, GetCart, GetCatalog,
    GetCategories, GetCurrentUser, GetFavorites, GetMyOrders, GetOrder, GetProduct, GetSalesReport, HideProduct, LoginUser,
    PlaceOrder, RegisterUser, RemoveFromCart, RemoveFromFavorites, UpdateProduct};

/** Единственное место, где реализации подставляются вместо интерфейсов. */
final class Container
{
    private Database $db;
    private Session $session;

    public function __construct()
    {
        $this->db = new Database();
        $this->session = new Session();
    }

    public function router(): Router
    {
        $pdo = $this->db->connection(...);
        $users = new PdoUserStorage($pdo());
        $products = new PdoProductStorage($pdo());
        $cart = new PdoCartStorage($pdo());
        $favs = new PdoFavoriteStorage($pdo());
        $orders = new PdoOrderStorage($pdo());
        $hasher = new PhpPasswordHasher();
        $s = $this->session;
        $current = new GetCurrentUser($users);

        $auth = new AuthController(new RegisterUser($users, $hasher), new LoginUser($users, $hasher), $current, $s);
        $catalog = new CatalogController(new GetCatalog($products), new GetProduct($products), new GetCategories(new PdoCategoryStorage($pdo())));
        $cartC = new CartController(new GetCart($cart), new AddToCart($cart, $products), new ChangeCartQuantity($cart, $products), new RemoveFromCart($cart), $s);
        $favC = new FavoriteController(new GetFavorites($favs), new AddToFavorites($favs, $products), new RemoveFromFavorites($favs), $s);
        $orderC = new OrderController(new PlaceOrder($cart, $orders), new GetMyOrders($orders), new GetOrder($orders), $current, $s);
        $admin = new AdminController(new CreateProduct($products), new UpdateProduct($products), new HideProduct($products),
            new GetAllOrders($orders), new ChangeOrderStatus($orders), new GetSalesReport(new PdoReportStorage($pdo())));

        $r = new Router($s, fn (int $id) => $users->findById($id));
        $r->add('POST', '/api/auth/register', [$auth, 'register']);
        $r->add('POST', '/api/auth/login', [$auth, 'login']);
        $r->add('POST', '/api/auth/logout', [$auth, 'logout']);
        $r->add('GET', '/api/auth/me', [$auth, 'me'], 'user');
        $r->add('GET', '/api/categories', [$catalog, 'categories']);
        $r->add('GET', '/api/products', [$catalog, 'products']);
        $r->add('GET', '/api/products/{id}', [$catalog, 'product']);
        $r->add('GET', '/api/cart', [$cartC, 'show'], 'user');
        $r->add('POST', '/api/cart', [$cartC, 'add'], 'user');
        $r->add('PATCH', '/api/cart/{productId}', [$cartC, 'change'], 'user');
        $r->add('DELETE', '/api/cart/{productId}', [$cartC, 'remove'], 'user');
        $r->add('GET', '/api/favorites', [$favC, 'list'], 'user');
        $r->add('PUT', '/api/favorites/{productId}', [$favC, 'add'], 'user');
        $r->add('DELETE', '/api/favorites/{productId}', [$favC, 'remove'], 'user');
        $r->add('POST', '/api/orders', [$orderC, 'create'], 'user');
        $r->add('GET', '/api/orders', [$orderC, 'list'], 'user');
        $r->add('GET', '/api/orders/{id}', [$orderC, 'show'], 'user');
        $r->add('POST', '/api/admin/products', [$admin, 'createProduct'], 'admin');
        $r->add('PUT', '/api/admin/products/{id}', [$admin, 'updateProduct'], 'admin');
        $r->add('DELETE', '/api/admin/products/{id}', [$admin, 'hideProduct'], 'admin');
        $r->add('GET', '/api/admin/orders', [$admin, 'orders'], 'admin');
        $r->add('PATCH', '/api/admin/orders/{id}/status', [$admin, 'changeStatus'], 'admin');
        $r->add('GET', '/api/admin/reports/sales', [$admin, 'salesReport'], 'admin');
        return $r;
    }
}
