<?php
// Judul default halaman jika belum disetel sebelum include
$judulHalaman = $judul ?? 'KantinGO';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judulHalaman) ?></title>
  <link rel="icon" type="image/png" href="<?= e(BASE_URL . 'frontend/assets/img/logo-kantingo.png') ?>">

  <!-- Google Fonts: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- CSS Kustom KantinGO -->
  <link href="<?= e(BASE_URL . 'frontend/assets/css/kantingo.css?v=3') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">