<?php
require_once 'includes/db.php';

// Check if category filter is active
$cat_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

if ($cat_id > 0) {
    // Get destinations by category
    $stmt = $pdo->prepare("
        SELECT posts.*, categories.name AS category_name 
        FROM posts 
        JOIN categories ON posts.category_id = categories.id 
        WHERE posts.status = 'published' AND posts.category_id = ?
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute([$cat_id]);
    $posts = $stmt->fetchAll();

    // Get selected category name
    $stmtCat = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmtCat->execute([$cat_id]);
    $currentCategory = $stmtCat->fetchColumn();
} else {
    // Get all published destinations
    $stmt = $pdo->query("
        SELECT posts.*, categories.name AS category_name 
        FROM posts 
        JOIN categories ON posts.category_id = categories.id 
        WHERE posts.status = 'published'
        ORDER BY posts.created_at DESC
    ");
    $posts = $stmt->fetchAll();
    $currentCategory = null;
}

// Fetch all categories with count
$categoriesStmt = $pdo->query("
    SELECT categories.*, COUNT(posts.id) AS total_posts 
    FROM categories 
    LEFT JOIN posts ON categories.id = posts.category_id AND posts.status = 'published'
    GROUP BY categories.id 
    ORDER BY categories.name ASC
");
$allCategories = $categoriesStmt->fetchAll();

$pageTitle = $currentCategory ? $currentCategory : "Explore Egyptian Wonders";
require_once 'includes/header.php';
?>

<!-- Hero Banner -->
<div class="egypt-hero text-center shadow">
    <h1 class="display-5 fw-bold mb-2">
        <i class="bi bi-compass me-2 text-gold"></i>Discover Egypt
    </h1>
    <p class="lead mb-0 text-white-50">
        Experience 5,000 years of civilization, monumental wonders, turquoise Red Sea beaches, and golden desert oases.
    </p>
</div>

<div class="row">
    <!-- Destinations List Column -->
    <div class="col-lg-8 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold">
                <?php if ($currentCategory): ?>
                    <i class="bi bi-geo-alt-fill text-gold me-2"></i><?php echo htmlspecialchars($currentCategory); ?>
                <?php else: ?>
                    <i class="bi bi-stars text-gold me-2"></i>Featured Attractions
                <?php endif; ?>
            </h4>
            <?php if ($currentCategory): ?>
                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>All Destinations
                </a>
            <?php endif; ?>
        </div>

        <?php if (count($posts) > 0): ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6">
                        <div class="card h-100 place-card">
                            <?php if (!empty($post['image']) && file_exists('assets/images/' . $post['image'])): ?>
                                <img src="assets/images/<?php echo htmlspecialchars($post['image']); ?>" 
                                     class="card-img-top place-thumb" 
                                     alt="<?php echo htmlspecialchars($post['title']); ?>">
                            <?php else: ?>
                                <div class="place-thumb-placeholder">
                                    <i class="bi bi-bank"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-warning-subtle text-dark border border-warning fw-semibold">
                                        <i class="bi bi-geo-alt me-1 text-gold"></i><?php echo htmlspecialchars($post['category_name']); ?>
                                    </span>
                                </div>
                                <h5 class="card-title">
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?php 
                                        $snippet = strip_tags($post['content']);
                                        echo htmlspecialchars(substr($snippet, 0, 115)) . '...';
                                    ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-2 mt-auto border-top">
                                    <small class="text-secondary">
                                        <i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                    </small>
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-gold px-3">
                                        Explore <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center py-5 rounded-4">
                <i class="bi bi-geo-alt fs-2 d-block mb-2 text-warning"></i>
                <h5 class="fw-bold">No attractions found</h5>
                <p class="mb-0 text-muted">There are no published destinations in this category yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar Column -->
    <div class="col-lg-4">
        <!-- Categories Card -->
        <div class="card shadow-sm border-0 mb-4 rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-0">
                <i class="bi bi-map-fill text-gold me-2"></i>Destination Regions
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($allCategories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['id']; ?>" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-3 py-2 <?php echo ($cat_id == $cat['id']) ? 'active bg-dark-egypt text-white' : ''; ?>">
                        <span><i class="bi bi-chevron-right me-2 small"></i><?php echo htmlspecialchars($cat['name']); ?></span>
                        <span class="badge <?php echo ($cat_id == $cat['id']) ? 'bg-gold text-dark' : 'bg-light text-dark'; ?> rounded-pill">
                            <?php echo $cat['total_posts']; ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Travel Guide Tip -->
        <div class="card shadow-sm border-0 bg-warning-subtle rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="bi bi-sun-fill text-warning me-2"></i>Best Time to Visit
                </h5>
                <p class="small text-muted mb-0">
                    October through April offers pleasant weather for exploring ancient temples, walking through historic Cairo, and cruising the Nile River.
                </p>
            </div>
        </div>

        <!-- About Card -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-0">
                <i class="bi bi-info-circle-fill text-primary me-2"></i>About This Portal
            </div>
            <div class="card-body">
                <p class="card-text text-muted small mb-0">
                    <strong>Discover Egypt</strong> is a dynamic tourism website developed with PHP and MySQL to highlight Egypt rich heritage, coastal spots, and world-class tourist destinations.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
