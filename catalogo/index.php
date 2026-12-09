<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$categories = get_categories();
$category = trim(is_string($_GET['category'] ?? null) ? $_GET['category'] : '');
$validCategorySlugs = array_column($categories, 'slug');
if (!in_array($category, $validCategorySlugs, true)) {
    $category = '';
}
$query = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
$query = mb_substr($query, 0, 100, 'UTF-8');
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'popular';
if (!in_array($sort, ['popular', 'price-low', 'price-high', 'newest'], true)) {
    $sort = 'popular';
}
$maxCatalogPrice = get_max_catalog_price();
$priceCeiling = max(250000, (int) (ceil($maxCatalogPrice / 250000) * 250000));
$maxPriceValue = is_numeric($_GET['max_price'] ?? null) ? (int) $_GET['max_price'] : $priceCeiling;
$maxPriceValue = max(0, min($priceCeiling, $maxPriceValue));
$filters = ['q' => $query, 'category' => $category, 'max_price' => $maxPriceValue, 'sort' => $sort];
$pageSize = 8;
$totalProducts = count_products($filters);
$totalPages = max(1, (int) ceil($totalProducts / $pageSize));
$currentPage = max(1, min($totalPages, (int) ($_GET['page'] ?? 1)));
$products = get_products($filters, $pageSize, ($currentPage - 1) * $pageSize);
$pageTitle = 'Catálogo de tecnología | LaptopPro';
$pageDescription = 'Explorá notebooks, celulares, computadoras, monitores, componentes, periféricos, audio y dispositivos inteligentes en el catálogo LaptopPro.';
$pageCanonical = absolute_url('/catalogo/');
$active = 'catalogo';
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Catálogo', 'path' => null]];
$itemList = [];
foreach ($products as $index => $product) {
    $itemList[] = ['@type' => 'ListItem', 'position' => (($currentPage - 1) * $pageSize) + $index + 1, 'url' => absolute_url('/producto/' . $product['slug'] . '/'), 'name' => $product['name']];
}
$structuredData = [
    ['@type' => 'CollectionPage', 'name' => 'Catálogo de tecnología LaptopPro', 'description' => $pageDescription, 'url' => absolute_url('/catalogo/')],
    ['@type' => 'ItemList', 'name' => 'Productos de LaptopPro', 'numberOfItems' => $totalProducts, 'itemListElement' => $itemList],
    breadcrumb_schema($crumbs),
];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Elegí tu próximo equipo</p><h1>Catálogo de tecnología</h1><p>Encontrá notebooks, celulares, periféricos y más. Filtrá la selección hasta dar con lo que estabas buscando.</p></header>
  <div class="catalog-layout">
    <form class="filters" action="<?= h(url('/catalogo/')) ?>" method="get" aria-label="Filtros de productos">
      <h2>Filtrar productos</h2>
      <div class="filters-inner">
        <section class="filter-group"><h3><label for="category-filter">Categorías</label></h3><select id="category-filter" name="category" class="filter-select"><option value="">Todas las categorías</option><?php foreach ($categories as $item): ?><option value="<?= h($item['slug']) ?>"<?= $category === $item['slug'] ? ' selected' : '' ?>><?= h($item['name']) ?> (<?= (int) $item['product_count'] ?>)</option><?php endforeach; ?></select></section>
        <section class="filter-group"><h3><label for="price-range">Precio máximo</label></h3><input id="price-range" class="price-range" type="range" name="max_price" min="0" max="<?= $priceCeiling ?>" step="25000" value="<?= $maxPriceValue ?>"><div class="price-labels"><span>$ 0</span><output><?= money_ars($maxPriceValue) ?></output></div></section>
        <input type="hidden" name="q" value="<?= h($query) ?>">
        <input type="hidden" name="sort" value="<?= h($sort) ?>">
      </div>
      <button class="button button--primary button--block" type="submit">Aplicar filtros</button>
      <a class="filter-reset" href="<?= h(url('/catalogo/')) ?>">Limpiar filtros</a>
    </form>
    <div class="catalog-main">
      <form class="catalog-search" action="<?= h(url('/catalogo/')) ?>" method="get" role="search"><?= icon('search', 18) ?><label class="visually-hidden" for="filter-search">Buscar en el catálogo</label><input id="filter-search" type="search" name="q" value="<?= h($query) ?>" placeholder="Buscar por nombre, tipo o categoría" autocomplete="off"><?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= h($category) ?>"><?php endif; ?><input type="hidden" name="max_price" value="<?= $maxPriceValue ?>"><?php if ($sort !== 'popular'): ?><input type="hidden" name="sort" value="<?= h($sort) ?>"><?php endif; ?></form>
      <div class="catalog-tools"><p class="results-count"><strong><?= $totalProducts ?></strong> <?= $totalProducts === 1 ? 'producto encontrado' : 'productos encontrados' ?><?= $query !== '' ? ' para “' . h($query) . '”' : '' ?></p><form class="sort-control" action="<?= h(url('/catalogo/')) ?>" method="get"><label for="sort-products">Ordenar por</label><?php if ($query !== ''): ?><input type="hidden" name="q" value="<?= h($query) ?>"><?php endif; ?><?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= h($category) ?>"><?php endif; ?><input type="hidden" name="max_price" value="<?= $maxPriceValue ?>"><select id="sort-products" name="sort"><option value="popular"<?= $sort === 'popular' ? ' selected' : '' ?>>Más populares</option><option value="price-low"<?= $sort === 'price-low' ? ' selected' : '' ?>>Precio: menor a mayor</option><option value="price-high"<?= $sort === 'price-high' ? ' selected' : '' ?>>Precio: mayor a menor</option><option value="newest"<?= $sort === 'newest' ? ' selected' : '' ?>>Novedades</option></select><button class="sort-submit" type="submit">Ordenar</button></form></div>
      <?php if ($products === []): ?><section class="empty-state is-visible"><h2>No encontramos resultados</h2><p>Probá con otra búsqueda o quitá algún filtro.</p><a class="button button--outline" href="<?= h(url('/catalogo/')) ?>">Ver todos los productos</a></section><?php else: ?><div class="product-grid catalog-products"><?php foreach ($products as $product): ?><?= product_card($product) ?><?php endforeach; ?></div><?php endif; ?>
      <?php if ($totalPages > 1): ?><nav class="pagination" aria-label="Páginas del catálogo"><?php if ($currentPage > 1): $previousQuery = http_build_query(array_merge($_GET, ['page' => $currentPage - 1])); ?><a class="button button--outline" href="<?= h(url('/catalogo/?' . $previousQuery)) ?>" rel="prev">Anterior</a><?php endif; ?><span>Página <?= $currentPage ?> de <?= $totalPages ?></span><?php if ($currentPage < $totalPages): $nextQuery = http_build_query(array_merge($_GET, ['page' => $currentPage + 1])); ?><a class="button button--outline" href="<?= h(url('/catalogo/?' . $nextQuery)) ?>" rel="next">Siguiente <?= icon('arrow-right', 17) ?></a><?php endif; ?></nav><?php endif; ?>
    </div>
  </div>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
