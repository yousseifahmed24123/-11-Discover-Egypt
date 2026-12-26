<?php
// Header and Navigation
$isAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$basePath = $isAdmin ? '../' : '';

// Get categories for navigation dropdown
if (isset($pdo)) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $navCategories = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - " : ""; ?>Discover Egypt &bull; Tourism &amp; Heritage</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark-egypt shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo $basePath; ?>index.php">
            <i class="bi bi-compass fs-3 me-2 text-gold"></i>
            <span class="brand-title">Discover Egypt</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $basePath; ?>index.php">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>
                <?php if (!empty($navCategories)): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-geo-alt me-1"></i>Destinations
                    </a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <?php foreach ($navCategories as $cat): ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo $basePath; ?>index.php?category=<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php endif; ?>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-gold btn-sm text-dark fw-semibold px-3 shadow-sm" href="<?php echo $basePath; ?>admin/index.php">
                        <i class="bi bi-gear-fill me-1"></i>Admin Panel
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Content -->
<div class="container my-4">
