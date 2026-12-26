<?php
require_once '../includes/db.php';

// Quick statistics
$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalCats = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$publishedCount = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$draftCount = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();

// Fetch latest 5 attractions
$latestStmt = $pdo->query("
    SELECT posts.*, categories.name AS category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id 
    ORDER BY posts.created_at DESC 
    LIMIT 5
");
$recentPosts = $latestStmt->fetchAll();

$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';
?>

<div class="row">
    <!-- Admin Sidebar Menu -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 rounded-4 admin-menu overflow-hidden">
            <div class="card-header bg-dark-egypt text-white fw-bold py-3">
                <i class="bi bi-speedometer2 me-2 text-gold"></i>Tourism Admin
            </div>
            <div class="list-group list-group-flush">
                <a href="index.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-grid-fill me-2"></i>Dashboard
                </a>
                <a href="categories.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-folder-fill me-2"></i>Manage Categories
                </a>
                <a href="add_category.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-plus-circle-fill me-2"></i>Add Category
                </a>
                <a href="posts.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-bank me-2"></i>Manage Attractions
                </a>
                <a href="add_post.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-plus-square-fill me-2"></i>Add New Attraction
                </a>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Area -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0 fw-bold">Tourism Management Dashboard</h3>
            <a href="add_post.php" class="btn btn-gold btn-sm px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>New Attraction
            </a>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-white p-3 border-start border-primary border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Total Attractions</div>
                            <h3 class="fw-bold mb-0 text-primary"><?php echo $totalPosts; ?></h3>
                        </div>
                        <i class="bi bi-bank fs-1 text-primary-subtle"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-white p-3 border-start border-success border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Published</div>
                            <h3 class="fw-bold mb-0 text-success"><?php echo $publishedCount; ?></h3>
                        </div>
                        <i class="bi bi-check2-circle fs-1 text-success-subtle"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-white p-3 border-start border-warning border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Drafts</div>
                            <h3 class="fw-bold mb-0 text-warning"><?php echo $draftCount; ?></h3>
                        </div>
                        <i class="bi bi-pencil-square fs-1 text-warning-subtle"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-white p-3 border-start border-info border-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Categories</div>
                            <h3 class="fw-bold mb-0 text-info"><?php echo $totalCats; ?></h3>
                        </div>
                        <i class="bi bi-folder-symlink fs-1 text-info-subtle"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Posts Table -->
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Recently Added Attractions</span>
                <a href="posts.php" class="btn btn-sm btn-link text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Attraction Title</th>
                            <th>Region / Category</th>
                            <th>Status</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentPosts)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No attractions added yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentPosts as $p): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?php echo $p['id']; ?></td>
                                    <td>
                                        <?php if (!empty($p['image']) && file_exists('../assets/images/' . $p['image'])): ?>
                                            <img src="../assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="rounded" style="width: 45px; height: 35px; object-fit: cover;" alt="thumb">
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary"><i class="bi bi-bank"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="../post.php?id=<?php echo $p['id']; ?>" target="_blank" class="text-decoration-none fw-semibold text-dark">
                                            <?php echo htmlspecialchars($p['title']); ?>
                                        </a>
                                    </td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($p['category_name']); ?></span></td>
                                    <td>
                                        <?php if ($p['status'] == 'published'): ?>
                                            <span class="badge bg-success">Published</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
