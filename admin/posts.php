<?php
require_once '../includes/db.php';

// Handle post deletion with confirmation
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $delId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'yes';

    if ($delId > 0 && $confirmed) {
        // Also remove image file if exists
        $imgStmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
        $imgStmt->execute([$delId]);
        $imgName = $imgStmt->fetchColumn();
        if ($imgName && file_exists('../assets/images/' . $imgName)) {
            @unlink('../assets/images/' . $imgName);
        }

        $deleteStmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $deleteStmt->execute([$delId]);
        header("Location: posts.php?msg=deleted");
        exit;
    }
}

// Fetch all attractions with category info
$sql = "
    SELECT posts.*, categories.name AS category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id 
    ORDER BY posts.created_at DESC
";
$posts = $pdo->query($sql)->fetchAll();

$pageTitle = "Manage Attractions";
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
                <a href="categories.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-folder-fill me-2"></i>Manage Categories
                </a>
                <a href="add_category.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-plus-circle-fill me-2"></i>Add Category
                </a>
                <a href="posts.php" class="list-group-item list-group-item-action active">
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
            <h3 class="mb-0 fw-bold">All Tourist Attractions</h3>
            <a href="add_post.php" class="btn btn-gold btn-sm px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Attraction
            </a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i>Attraction added successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-warning alert-dismissible fade show rounded-3">
                    <i class="bi bi-trash-fill me-2"></i>Attraction deleted successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Delete Confirmation Banner -->
        <?php if (isset($_GET['action']) && $_GET['action'] === 'delete' && !isset($_GET['confirm'])): 
            $confirmId = (int)$_GET['id'];
            $findStmt = $pdo->prepare("SELECT title FROM posts WHERE id = ?");
            $findStmt->execute([$confirmId]);
            $postToDelete = $findStmt->fetch();
        ?>
            <?php if ($postToDelete): ?>
                <div class="alert alert-danger border-2 shadow-sm rounded-4 mb-4">
                    <h5 class="alert-heading fw-bold">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Delete
                    </h5>
                    <p class="mb-2">Are you sure you want to delete: <strong>"<?php echo htmlspecialchars($postToDelete['title']); ?>"</strong>?</p>
                    <p class="small text-danger mb-0">This action cannot be undone.</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="posts.php?action=delete&id=<?php echo $confirmId; ?>&confirm=yes" class="btn btn-danger btn-sm px-3">
                            <i class="bi bi-trash me-1"></i>Yes, Delete
                        </a>
                        <a href="posts.php" class="btn btn-secondary btn-sm px-3">Cancel</a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#ID</th>
                            <th>Photo</th>
                            <th>Attraction Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th style="width: 120px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No attractions found. Add your first destination!</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td class="text-muted fw-bold"><?php echo $post['id']; ?></td>
                                    <td>
                                        <?php if (!empty($post['image']) && file_exists('../assets/images/' . $post['image'])): ?>
                                            <img src="../assets/images/<?php echo htmlspecialchars($post['image']); ?>" alt="thumbnail" class="rounded" style="width: 48px; height: 38px; object-fit: cover;">
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="bi bi-bank text-gold"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="../post.php?id=<?php echo $post['id']; ?>" target="_blank" class="text-decoration-none fw-semibold text-dark">
                                            <?php echo htmlspecialchars($post['title']); ?>
                                            <i class="bi bi-box-arrow-up-right small text-muted ms-1"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($post['status'] == 'published'): ?>
                                            <span class="badge bg-success">Published</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                                    <td class="text-end">
                                        <a href="posts.php?action=delete&id=<?php echo $post['id']; ?>" class="btn btn-outline-danger btn-sm" title="Delete Attraction">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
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
