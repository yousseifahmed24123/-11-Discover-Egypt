<?php
require_once '../includes/db.php';

$errorMessage = "";

// Form processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['name'] ?? '');

    if (empty($category_name)) {
        $errorMessage = "Please enter a category name.";
    } else {
        // Check if category name already exists
        $checkStmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
        $checkStmt->execute([$category_name]);

        if ($checkStmt->fetch()) {
            $errorMessage = "This category already exists.";
        } else {
            // Insert category
            $insertStmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $insertStmt->execute([$category_name]);

            header("Location: categories.php?msg=added");
            exit;
        }
    }
}

$pageTitle = "Add Tourism Category";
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
                <a href="add_category.php" class="list-group-item list-group-item-action active">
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
            <h3 class="mb-0 fw-bold">Add Destination Category</h3>
            <a href="categories.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Categories
            </a>
        </div>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <form action="add_category.php" method="POST">
                    <div class="mb-3">
                        <label for="catName" class="form-label fw-semibold">Category / Region Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="catName" class="form-control" placeholder="e.g. Mediterranean Coast, Sinai Peninsula, Aswan &amp; Nubia" required>
                        <div class="form-text">Choose a descriptive category name for grouping tourist attractions.</div>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-gold px-4">
                            <i class="bi bi-check-lg me-1"></i>Save Category
                        </button>
                        <a href="categories.php" class="btn btn-light px-3 ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
