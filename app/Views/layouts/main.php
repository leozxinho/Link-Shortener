<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Link Shortener' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/shortener.css') ?>" rel="stylesheet">
    
    <?= $this->renderSection('head') ?>
</head>
<body>
    <?= $this->renderSection('content') ?>
    
    <!-- Custom JavaScript -->
    <script src="<?= base_url('assets/js/shortener.js') ?>"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>