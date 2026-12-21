
<?php

require_once __DIR__ . '/../includes/init.php';

// Filter pencarian
$q = trim($_GET['q'] ?? '');
$categoryId = filter_input(
    INPUT_GET,
    'category_id',
    FILTER_VALIDATE_INT
);

$categoryId = $categoryId ?: null;

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

// Ambil kategori
$categoryStmt = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name ASC'
);

$categories = $categoryStmt->fetchAll();

// Filter kendaraan
$where = ["v.status = 'available'"];
$params = [];

if ($q !== '') {
    $where[] = 'v.name LIKE :q';
    $params['q'] = '%' . $q . '%';
}

if ($categoryId !== null) {
    $where[] = 'v.category_id = :category_id';
    $params['category_id'] = $categoryId;
}

$whereSql = implode(' AND ', $where);

// Hitung jumlah kendaraan
$countSql = "
    SELECT COUNT(*)
    FROM vehicles v
    WHERE $whereSql
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalVehicles = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalVehicles / $limit));

// Ambil kendaraan
$sql = "
    SELECT
        v.id,
        v.name,
        v.description,
        v.price_per_day,
        v.capacity,
        v.photo,
        c.name AS category_name
    FROM vehicles v
    INNER JOIN categories c
        ON c.id = v.category_id
    WHERE $whereSql
    ORDER BY v.created_at DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$vehicles = $stmt->fetchAll();

// Tampilkan melalui customer layout
$page_title = 'Rental Mobil Terbaik - Carento';

$content = __DIR__ . '/../views/layouts/customer/catalog-content.php';

require __DIR__ . '/../views/layouts/customer.php';
