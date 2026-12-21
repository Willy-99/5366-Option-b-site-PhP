<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        try {
            if (localStorage.getItem('tomtroc-contrast') === 'high') {
                document.documentElement.dataset.contrast = 'high';
            }
        } catch (error) {
            // Le site reste utilisable si le stockage est indisponible.
        }
    </script>
    <link rel="stylesheet" href="css/style.css">
</head>
