<?php
require __DIR__ . '/../database.php';
require __DIR__ . '/../blog.php';

// Initialize database connection
$db = (new Database())->connect();

// Initialize blog object
$blog = new Blog($db);

// Fetch all posts
$posts = $blog->GetAllPost();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">📝 Blog Posts</h2>
            <a href="create.php" class="btn btn-success">➕ Create New Post</a>
        </div>

        <?php if (!empty($posts)): ?>
            <div class="row">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-4">
                            <?php if (!empty($post['image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>"
                                    class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;" alt="Post Image">
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title text-dark">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </h5>
                                <p class="card-text text-muted"
                                    style="max-height: 80px; overflow: hidden; text-overflow: ellipsis;">
                                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                                </p>
                            </div>
                            <div class="card-footer bg-white border-0 d-flex justify-content-between">
                                <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="delete.php?id=<?php echo $post['id']; ?>"
                                    onclick="return confirm('Are you sure you want to delete this post?');"
                                    class="btn btn-sm btn-danger">🗑 Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No blog posts found.</div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>