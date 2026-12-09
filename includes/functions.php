<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO
{
    return \Nexora\Database\Connection::get();
}

function url(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    return APP_BASE_PATH . ($path === '/' ? '/' : $path);
}

function absolute_url(string $path = '/'): string
{
    return APP_URL . url($path);
}

function money_ars(int|float|string $amount): string
{
    return '$ ' . number_format((float) $amount, 0, ',', '.');
}

function icon(string $name, int $size = 20, string $class = ''): string
{
    $paths = [
        'arrow-right' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'cart' => '<path d="M3 4h2l2.3 11.1a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
        'compare' => '<path d="M4 7h13l-3-3m3 3-3 3M20 17H7l3 3m-3-3 3-3"/>',
        'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'laptop' => '<rect x="4" y="5" width="16" height="12" rx="1.5"/><path d="M2.5 20h19"/>',
        'desktop' => '<rect x="3" y="4" width="18" height="13" rx="1.5"/><path d="M12 17v3m-4 0h8"/>',
        'phone' => '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18.5h2"/>',
        'monitor' => '<rect x="2.5" y="4" width="19" height="13" rx="1.5"/><path d="M12 17v3m-4 0h8"/>',
        'cpu' => '<rect x="6" y="6" width="12" height="12" rx="1"/><path d="M9 9h6v6H9zM9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/>',
        'keyboard' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><path d="M6 10h.01M9 10h.01M12 10h.01M15 10h.01M18 10h.01M6 13h.01M9 13h.01M12 13h.01M15 13h.01M18 13h.01M8 16h8"/>',
        'audio' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h2v-8H4Zm16 0h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-2v-8h1Z"/>',
        'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/>',
        'truck' => '<path d="M3 6h11v11H3zM14 10h4l3 3v4h-7"/><circle cx="7.5" cy="18" r="1.7"/><circle cx="17.5" cy="18" r="1.7"/>',
        'shield' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
        'headset' => '<path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M3 13h4v7H5a2 2 0 0 1-2-2v-5Zm18 0h-4v7h2a2 2 0 0 0 2-2v-5Z"/>',
        'refresh' => '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2"/>',
        'spark' => '<path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-2-5.8L4 11l6-2.2L12 3ZM19 14l1 2.5 2.5 1-2.5 1L19 21l-1-2.5-2.5-1 2.5-1L19 14Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'pin' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'phoneCall' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3.2a2 2 0 0 1-.6 1.7L7.7 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.7-.6l3.2.5a2 2 0 0 1 2.1 2.4Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'trash' => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
    ];
    $svgClass = $class !== '' ? ' class="' . h($class) . '"' : '';
    return '<svg' . $svgClass . ' width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? $paths['spark']) . '</svg>';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function require_valid_csrf(): void
{
    $sent = (string) ($_POST['csrf_token'] ?? '');
    $known = (string) ($_SESSION['csrf_token'] ?? '');
    if ($known === '' || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('La sesión del formulario venció. Volvé a cargar la página e intentá otra vez.');
    }
}

function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function pull_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function safe_return_path(string $candidate, string $fallback = '/'): string
{
    if ($candidate === '' || str_contains($candidate, "\r") || str_contains($candidate, "\n")) {
        return $fallback;
    }
    $path = parse_url($candidate, PHP_URL_PATH);
    $query = parse_url($candidate, PHP_URL_QUERY);
    if (!is_string($path) || !str_starts_with($path, '/') || str_starts_with($path, '//')) {
        return $fallback;
    }
    if ($path === APP_BASE_PATH) {
        $path = '/';
    } elseif (str_starts_with($path, APP_BASE_PATH . '/')) {
        $path = substr($path, strlen(APP_BASE_PATH));
    }
    return $path . (is_string($query) && $query !== '' ? '?' . $query : '');
}

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;
    if ($loaded) {
        return $user;
    }
    $loaded = true;
    $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$userId) {
        return null;
    }
    $user = (new \Nexora\DAO\UserDAO(db()))->findById((int) $userId);
    if ($user === null) {
        unset($_SESSION['user_id']);
    }
    return $user;
}

function guest_wishlist_ids(): array
{
    $sessionWishlist = is_array($_SESSION['wishlist'] ?? null) ? $_SESSION['wishlist'] : [];
    $ids = [];
    foreach ($sessionWishlist as $key => $value) {
        $id = is_string($key) ? $key : (is_string($value) ? $value : '');
        if ($id !== '' && preg_match('/^[A-Za-z0-9_-]{1,80}$/D', $id)) {
            $ids[$id] = true;
        }
    }
    $_SESSION['wishlist'] = $ids;
    return array_keys($ids);
}

function merge_guest_wishlist(int $userId): void
{
    $guestIds = guest_wishlist_ids();
    if ($guestIds !== []) {
        $activeProducts = (new \Nexora\DAO\ProductDAO(db()))->findActiveByIds($guestIds);
        (new \Nexora\DAO\WishlistDAO(db()))->addMany($userId, array_keys($activeProducts));
    }
    unset($_SESSION['wishlist']);
}

function get_wishlist_ids(): array
{
    $user = current_user();
    if ($user === null) {
        return guest_wishlist_ids();
    }

    static $cache = [];
    $userId = (int) $user['id'];
    if (!array_key_exists($userId, $cache)) {
        merge_guest_wishlist($userId);
        $cache[$userId] = (new \Nexora\DAO\WishlistDAO(db()))->findActiveProductIds($userId);
    }
    return $cache[$userId];
}

function is_product_wishlisted(string $productId): bool
{
    return in_array($productId, get_wishlist_ids(), true);
}

function set_wishlist_saved(string $productId, bool $saved): int
{
    $user = current_user();
    if ($user !== null) {
        $userId = (int) $user['id'];
        $wishlist = new \Nexora\DAO\WishlistDAO(db());
        if ($saved) {
            $wishlist->add($userId, $productId);
        } else {
            $wishlist->remove($userId, $productId);
        }
        return $wishlist->countActiveByUser($userId);
    }

    $ids = array_fill_keys(guest_wishlist_ids(), true);
    if ($saved) {
        $ids[$productId] = true;
    } else {
        unset($ids[$productId]);
    }
    $_SESSION['wishlist'] = $ids;
    return count($ids);
}

function get_wishlist_products(): array
{
    $user = current_user();
    if ($user !== null) {
        get_wishlist_ids();
        return (new \Nexora\DAO\WishlistDAO(db()))->findActiveProductsByUser((int) $user['id']);
    }

    $ids = get_wishlist_ids();
    if ($ids === []) {
        return [];
    }
    $products = (new \Nexora\DAO\ProductDAO(db()))->findActiveByIds($ids);
    $orderedProducts = [];
    foreach ($ids as $id) {
        if (isset($products[$id])) {
            $orderedProducts[] = $products[$id];
        }
    }
    return $orderedProducts;
}

function wishlist_button_markup(array $product, string $variant = ''): string
{
    $productId = (string) $product['id'];
    $productName = (string) $product['name'];
    $saved = is_product_wishlisted($productId);
    $class = 'wishlist-toggle' . ($saved ? ' is-saved' : '') . ($variant !== '' ? ' wishlist-toggle--' . h($variant) : '');
    $label = ($saved ? 'Quitar ' . $productName . ' de' : 'Guardar ' . $productName . ' en') . ' la lista de deseos';
    $returnTo = safe_return_path((string) ($_SERVER['REQUEST_URI'] ?? '/'), '/');

    return '<form class="wishlist-toggle-form" data-wishlist-form action="' . h(url('/carrito/')) . '" method="post">'
        . csrf_field()
        . '<input type="hidden" name="action" value="wishlist-toggle"><input type="hidden" name="product_id" value="' . h($productId) . '"><input type="hidden" name="product_name" value="' . h($productName) . '"><input type="hidden" name="return_to" value="' . h($returnTo) . '">'
        . '<button class="' . $class . '" type="submit" aria-label="' . h($label) . '" aria-pressed="' . ($saved ? 'true' : 'false') . '" data-wishlist-button>'
        . icon('heart', 18) . '<span class="visually-hidden" data-wishlist-feedback></span></button></form>';
}

function require_login(string $next = '/cuenta/'): array
{
    $user = current_user();
    if ($user === null) {
        $_SESSION['login_next'] = safe_return_path($next, '/cuenta/');
        set_flash('Ingresá a tu cuenta para continuar.', 'error');
        redirect('/cuenta/ingresar.php');
    }
    return $user;
}

function get_cart_snapshot(): array
{
    $cart = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
    $items = [];
    foreach ($cart as $id => $quantity) {
        if (!is_string($id) || !is_numeric($quantity) || (int) $quantity < 1) {
            unset($_SESSION['cart'][$id]);
            continue;
        }
        $items[$id] = min(10, max(1, (int) $quantity));
    }
    $_SESSION['cart'] = $items;
    if ($items === []) {
        return ['items' => [], 'subtotal' => 0.0, 'shipping' => 0.0, 'total' => 0.0];
    }
    $products = (new \Nexora\DAO\ProductDAO(db()))->findActiveByIds(array_keys($items));
    $subtotal = 0.0;
    foreach ($items as $id => $quantity) {
        if (!isset($products[$id])) {
            unset($_SESSION['cart'][$id], $items[$id]);
            continue;
        }
        $subtotal += (float) $products[$id]['price'] * $quantity;
    }
    $shipping = $subtotal === 0.0 || $subtotal >= 250000 ? 0.0 : 8900.0;
    return ['items' => array_intersect_key($products, $items), 'quantities' => $items, 'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping];
}

function address_fields_from_post(): array
{
    $keys = ['label', 'recipient_name', 'phone', 'street', 'street_number', 'floor', 'apartment', 'neighborhood', 'city', 'province', 'postal_code', 'delivery_notes'];
    $values = [];
    foreach ($keys as $key) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    return $values;
}

function validate_address_fields(array $address): array
{
    $errors = [];
    foreach (['recipient_name' => 'nombre de quien recibe', 'phone' => 'teléfono', 'street' => 'calle', 'street_number' => 'número de puerta', 'city' => 'localidad', 'province' => 'provincia', 'postal_code' => 'código postal'] as $key => $label) {
        if ($address[$key] === '') {
            $errors[] = 'Completá el campo ' . $label . '.';
        }
    }
    $lengthLimits = ['label' => 40, 'recipient_name' => 100, 'phone' => 30, 'street' => 120, 'street_number' => 20, 'floor' => 12, 'apartment' => 12, 'neighborhood' => 80, 'city' => 80, 'province' => 80, 'postal_code' => 16, 'delivery_notes' => 240];
    foreach ($lengthLimits as $key => $maximum) {
        if (mb_strlen($address[$key]) > $maximum) {
            $errors[] = 'Uno de los datos de entrega supera el largo permitido.';
            break;
        }
    }
    $address['label'] = $address['label'] !== '' ? mb_substr($address['label'], 0, 40) : 'Casa';
    return [$address, $errors];
}

function get_categories(): array
{
    return (new \Nexora\DAO\CategoryDAO(db()))->findAllWithProductCount();
}

function get_product_by_slug(string $slug): ?array
{
    return (new \Nexora\DAO\ProductDAO(db()))->findActiveBySlug($slug);
}

function product_image_url(array $product): string
{
    $slug = (string) ($product['slug'] ?? '');
    if ($slug !== '' && preg_match('/^[a-z0-9-]+$/i', $slug)) {
        $filename = $slug . '.png';
        if (is_file(dirname(__DIR__) . '/assets/images/products/' . $filename)) {
            return url('/assets/images/products/' . rawurlencode($filename));
        }
    }
    return (string) ($product['image_url'] ?? '');
}

function product_brand_name(array $product): string
{
    return str_ireplace('Nexora', APP_NAME, (string) ($product['brand'] ?? ''));
}

function get_products(array $filters = [], int $limit = 100, int $offset = 0): array
{
    return (new \Nexora\DAO\ProductDAO(db()))->findCatalog($filters, $limit, $offset);
}

function count_products(array $filters = []): int
{
    return (new \Nexora\DAO\ProductDAO(db()))->countCatalog($filters);
}

function get_max_catalog_price(): int
{
    return (new \Nexora\DAO\ProductDAO(db()))->findMaxActivePrice();
}

function get_related_products(array $product, int $limit = 4): array
{
    return (new \Nexora\DAO\ProductDAO(db()))->findRelated($product, $limit);
}

function product_card(array $product): string
{
    $sale = $product['compare_at'] !== null && (float) $product['compare_at'] > (float) $product['price'];
    $tag = trim((string) ($product['tag'] ?? ''));
    $tagMarkup = $tag !== '' ? '<span class="product-tag' . ($sale ? ' product-tag--sale' : '') . '">' . h($tag) . '</span>' : '';
    $compare = $sale ? '<span class="price-old">' . money_ars($product['compare_at']) . '</span>' : '';
    $stock = max(0, (int) ($product['stock_quantity'] ?? 0));
    $available = $stock > 0;
    $stockText = $available ? ($stock <= 3 ? 'Quedan ' . $stock : 'Disponible') : 'Agotado';
    $stockClass = $available ? 'stock-note' : 'stock-note stock-note--empty';
    $imageUrl = product_image_url($product);
    $wishlistButton = wishlist_button_markup($product);
    $addForm = $available
        ? '<form action="' . h(url('/carrito/')) . '" method="post">' . csrf_field() . '<input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="' . h($product['id']) . '"><input type="hidden" name="quantity" value="1"><button class="product-add" type="submit" aria-label="Agregar ' . h($product['name']) . ' al carrito">' . icon('plus', 18) . '</button></form>'
        : '<span class="product-add product-add--disabled" aria-label="Producto agotado">' . icon('close', 17) . '</span>';
    $href = url('/producto/' . rawurlencode((string) $product['slug']) . '/');
    return '<article class="product-card"><a class="product-image-link" href="' . h($href) . '" aria-label="Ver ' . h($product['name']) . '">' . $tagMarkup . '<img src="' . h($imageUrl) . '" alt="' . h($product['image_alt']) . '" width="640" height="520" loading="lazy" decoding="async"></a>' . $wishlistButton . '<div class="product-info"><span class="product-category">' . h($product['category_name']) . '</span><a class="product-title" href="' . h($href) . '">' . h($product['name']) . '</a><p class="product-short">' . h($product['short_description']) . '</p><div class="product-prices"><span class="price-now">' . money_ars($product['price']) . '</span>' . $compare . '<span class="price-unit">ARS</span></div><div class="product-bottom"><span class="' . $stockClass . '"><span class="stock-dot"></span>' . h($stockText) . '</span>' . $addForm . '</div></div></article>';
}

function breadcrumb_schema(array $items): array
{
    $elements = [];
    foreach ($items as $index => $item) {
        $entry = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $item['label']];
        if (!empty($item['path'])) {
            $entry['item'] = absolute_url($item['path']);
        }
        $elements[] = $entry;
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $elements];
}

function render_breadcrumb(array $items): void
{
    echo '<nav class="breadcrumb" aria-label="Ruta de navegación">';
    foreach ($items as $index => $item) {
        if ($index > 0) {
            echo icon('chevron-right', 13);
        }
        if (!empty($item['path']) && $index < count($items) - 1) {
            echo '<a href="' . h(url($item['path'])) . '">' . h($item['label']) . '</a>';
        } else {
            echo '<span aria-current="page">' . h($item['label']) . '</span>';
        }
    }
    echo '</nav>';
}

function json_ld(array $items): string
{
    return json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '[]';
}
