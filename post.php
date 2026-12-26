<?php
require_once 'includes/db.php';

// Get attraction ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch single destination details with category name
$stmt = $pdo->prepare("
    SELECT posts.*, categories.name AS category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id 
    WHERE posts.id = ?
");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: index.php");
    exit;
}

// Fetch related attractions in the same category
$relStmt = $pdo->prepare("
    SELECT id, title, image, created_at 
    FROM posts 
    WHERE category_id = ? AND id != ? AND status = 'published'
    ORDER BY created_at DESC 
    LIMIT 3
");
$relStmt->execute([$post['category_id'], $id]);
$relatedPosts = $relStmt->fetchAll();

$pageTitle = $post['title'];
require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item">
            <a href="index.php?category=<?php echo $post['category_id']; ?>" class="text-decoration-none">
                <?php echo htmlspecialchars($post['category_name']); ?>
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($post['title']); ?></li>
    </ol>
</nav>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8 mb-4">
        <article class="place-single">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-gold text-dark fw-semibold">
                    <i class="bi bi-geo-alt-fill me-1"></i><?php echo htmlspecialchars($post['category_name']); ?>
                </span>
                <?php if ($post['status'] == 'draft'): ?>
                    <span class="badge bg-secondary">Draft Preview</span>
                <?php endif; ?>
            </div>

            <h1 class="fw-bold mt-2 mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>

            <div class="place-meta d-flex flex-wrap gap-3">
                <span><i class="bi bi-calendar3 me-1 text-gold"></i>Updated: <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                <span><i class="bi bi-folder2-open me-1 text-gold"></i>Category: <?php echo htmlspecialchars($post['category_name']); ?></span>
            </div>

            <?php if (!empty($post['image']) && file_exists('assets/images/' . $post['image'])): ?>
                <div class="mb-4 text-center">
                    <img src="assets/images/<?php echo htmlspecialchars($post['image']); ?>" 
                         class="img-fluid rounded-4 shadow-sm w-100" 
                         alt="<?php echo htmlspecialchars($post['title']); ?>" 
                         style="max-height: 440px; object-fit: cover;">
                </div>
            <?php endif; ?>

            <div class="place-body mt-4">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center">
                <a href="index.php" class="btn btn-outline-dark btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i>Back to All Attractions
                </a>
                <a href="index.php?category=<?php echo $post['category_id']; ?>" class="btn btn-light btn-sm px-3 border">
                    More in <?php echo htmlspecialchars($post['category_name']); ?>
                </a>
            </div>
        </article>
    </div>

    <!-- Related Attractions Sidebar -->
    <div class="col-lg-4">
        <?php if (!empty($relatedPosts)): ?>
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-header bg-white fw-bold py-3 border-0">
                    <i class="bi bi-compass-fill text-gold me-2"></i>Nearby &amp; Related Sites
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($relatedPosts as $rel): ?>
                        <a href="post.php?id=<?php echo $rel['id']; ?>" class="list-group-item list-group-item-action py-3 border-0 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($rel['image']) && file_exists('assets/images/' . $rel['image'])): ?>
                                    <img src="assets/images/<?php echo htmlspecialchars($rel['image']); ?>" class="rounded-3" style="width: 55px; height: 50px; object-fit: cover;" alt="thumb">
                                <?php else: ?>
                                    <div class="rounded-3 bg-light text-gold d-flex align-items-center justify-content-center" style="width: 55px; height: 50px;">
                                        <i class="bi bi-bank"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-semibold text-dark small mb-1"><?php echo htmlspecialchars($rel['title']); ?></div>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i><?php echo date('M d, Y', strtotime($rel['created_at'])); ?></small>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Practical Visitor Tips -->
        <div class="card shadow-sm border-0 bg-light rounded-4">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-2">
                    <i class="bi bi-info-circle text-primary me-2"></i>Visitor Information
                </h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li>Entry tickets can be purchased at official site gates or online via the Ministry of Tourism &amp; Antiquities portal.</li>
                    <li>Respect antiquities by avoiding flash photography inside royal tombs.</li>
                    <li>Wear breathable cotton attire and sun protection.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
