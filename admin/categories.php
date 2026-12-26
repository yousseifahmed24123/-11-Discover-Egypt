<?php
require_once '../includes/db.php';

// Fetch all categories with post count
$sql = "
    SELECT categories.*, COUNT(posts.id) AS post_count 
    FROM categories 
    LEFT JOIN posts ON categories.id = posts.category_id 
    GROUP BY categories.id 
    ORDER BY categories.created_at DESC
";
$categories = $pdo->query($sql)->fetchAll();

$pageTitle = "Tourism Categories";
require_once '../includes/header.php';
?>

<div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 rounded-4 admin-menu overflow-hidden">
            <div class="card-header bg-dark-egypt text-white fw-bold py-3">
                <i class="bi bi-speedometer2 me-2 text-gold"></i>Tourism Admin
            </div>
            <div class="list-group list-group-flush">
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-grid-fill me-2"></i>Dashboard
                </a>
                <a href="categories.php" class="list-group-item list-group-item-action active">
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

    <!-- Main Content -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0 fw-bold">Destination Categories</h3>
            <a href="add_category.php" class="btn btn-gold btn-sm px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Category
            </a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>Category added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">#ID</th>
                            <th>Category / Region Name</th>
                            <th>Total Attractions</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No categories created yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?php echo $cat['id']; ?></td>
                                    <td>
                                        <span class="fw-semibold text-dark">
                                            <i class="bi bi-folder-fill text-gold me-2"></i><?php echo htmlspecialchars($cat['name']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill">
                                            <?php echo $cat['post_count']; ?> destinations
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?php echo date('M d, Y', strtotime($cat['created_at'])); ?></td>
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
