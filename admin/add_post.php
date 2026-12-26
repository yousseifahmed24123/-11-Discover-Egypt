<?php
require_once '../includes/db.php';

$errorMessage = "";

// Fetch available categories for the dropdown
$categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $categoriesStmt->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'published';
    $imageName = null;

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileExt, $allowedExts)) {
            // Generate unique file name
            $imageName = 'attraction_' . time() . '_' . uniqid() . '.' . $fileExt;
            $uploadDir = '../assets/images/';
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            move_uploaded_file($fileTmp, $uploadDir . $imageName);
        } else {
            $errorMessage = "Invalid image format. Allowed formats: JPG, PNG, GIF, WEBP.";
        }
    }

    // Basic Validation
    if (empty($errorMessage)) {
        if (empty($title)) {
            $errorMessage = "Please enter the attraction title.";
        } elseif (empty($content)) {
            $errorMessage = "Please enter the description and visitor information.";
        } elseif ($category_id <= 0) {
            $errorMessage = "Please select a category.";
        } elseif (!in_array($status, ['published', 'draft'])) {
            $errorMessage = "Invalid status selected.";
        } else {
            // Insert into database
            $sql = "INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $pdo->prepare($sql);
            $insertStmt->execute([$title, $content, $imageName, $category_id, $status]);

            header("Location: posts.php?msg=added");
            exit;
        }
    }
}

$pageTitle = "Add New Attraction";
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
                <a href="posts.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-bank me-2"></i>Manage Attractions
                </a>
                <a href="add_post.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-plus-square-fill me-2"></i>Add New Attraction
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0 fw-bold">Add Tourist Attraction</h3>
            <a href="posts.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Attractions
            </a>
        </div>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($categories)): ?>
            <div class="alert alert-warning rounded-3">
                <i class="bi bi-exclamation-circle me-2"></i>No categories found. Please <a href="add_category.php" class="alert-link">add a category</a> first before publishing an attraction.
            </div>
        <?php else: ?>
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <form action="add_post.php" method="POST" enctype="multipart/form-data">
                        <!-- Attraction Title -->
                        <div class="mb-3">
                            <label for="postTitle" class="form-label fw-semibold">Attraction Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="postTitle" class="form-control" 
                                   placeholder="e.g. Philae Temple of Isis in Aswan" 
                                   value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                        </div>

                        <!-- Category & Status -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="categorySelect" class="form-label fw-semibold">Destination Region / Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="categorySelect" class="form-select" required>
                                    <option value="">-- Choose Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="statusSelect" class="form-label fw-semibold">Publish Status <span class="text-danger">*</span></label>
                                <select name="status" id="statusSelect" class="form-select">
                                    <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                    <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                </select>
                            </div>
                        </div>

                        <!-- Attraction Photo -->
                        <div class="mb-3">
                            <label for="postImage" class="form-label fw-semibold">Attraction Photo (Optional)</label>
                            <input type="file" name="image" id="postImage" class="form-control" accept="image/*">
                            <div class="form-text">Upload a landscape photo of the landmark (JPG, PNG, GIF, WEBP).</div>
                        </div>

                        <!-- Description & Guide -->
                        <div class="mb-4">
                            <label for="postContent" class="form-label fw-semibold">Description, History &amp; Travel Guide <span class="text-danger">*</span></label>
                            <textarea name="content" id="postContent" class="form-control" rows="10" 
                                      placeholder="Write historical background, visitor highlights, opening hours, and travel tips..." required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                            <div class="form-text">Include key historical facts, activities, and tips for tourists.</div>
                        </div>

                        <!-- Buttons -->
                        <div class="pt-2">
                            <button type="submit" class="btn btn-gold px-4 shadow-sm">
                                <i class="bi bi-check-lg me-1"></i>Publish Attraction
                            </button>
                            <a href="posts.php" class="btn btn-light px-3 ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
