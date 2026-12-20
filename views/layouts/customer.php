<?php
require_once dirname(__DIR__, 2) . '/partials/customer-navbar.php';
?>

<main class="customer-main">
    <?php
    if (!empty($content)) {
        require $content;
    }
    ?>
</main>

<?php
require_once dirname(__DIR__, 2) . '/partials/customer-footer.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Carento - Layanan rental mobil mudah, nyaman, dan terpercaya.">

    <title><?= e($page_title) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet"
          href="/Transportation-Rent/assets/css/frontend.css">

    <!-- Customer CSS -->
    <link rel="stylesheet"
          href="/Transportation-Rent/assets/css/customer.css">

    <!-- Additional page CSS -->
    <?php if (!empty($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?= e($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>

</head>

<body>

    <!-- Customer Navbar -->
    <?php
    require_once __DIR__ . '/../partials/customer-navbar.php';
    ?>

    <!-- Main Content -->
    <main class="customer-main">

        <?php
        // Render page content
        if (!empty($content)) {
            require $content;
        }
        ?>

    </main>

    <!-- Customer Footer -->
    <?php
    require_once __DIR__ . '/../partials/customer-footer.php';
    ?>

    <!-- Main JavaScript -->
    <script src="/Transportation-Rent/assets/js/frontend.js"></script>

    <!-- Customer JavaScript -->
    <script src="/Transportation-Rent/assets/js/customer.js"></script>

    <!-- Additional page JavaScript -->
    <?php if (!empty($extra_js)): ?>
        <?php foreach ($extra_js as $js): ?>
            <script src="<?= e($js) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>
