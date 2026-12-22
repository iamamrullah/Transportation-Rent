
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Carento - Rental mobil mudah, nyaman, dan terpercaya.">

    <title><?= e($page_title ?? 'Carento - Rental Mobil') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="/Transportation-Rent/assets/css/frontend.css">

    <link rel="stylesheet"
          href="/Transportation-Rent/assets/css/customer.css">
</head>

<body>

    <?php require_once dirname(__DIR__, 2) . '/partials/customer-navbar.php'; ?>

    <main class="customer-main">

        <?php if (!empty($content)): ?>
            <?php require $content; ?>
        <?php endif; ?>

    </main>

    <?php require_once dirname(__DIR__, 2) . '/partials/customer-footer.php'; ?>

    <script src="/Transportation-Rent/assets/js/frontend.js"></script>
    <script src="/Transportation-Rent/assets/js/customer.js"></script>

</body>
</html>
