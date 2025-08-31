<?php
require __DIR__ . '/../database.php';
require __DIR__ . '/../blog.php';

$db = (new Database())->connect();
$blog = new Blog($db);

if (!isset($_GET['id'])) {
    echo "No post ID provided.";
    exit;
}

$post = $blog->getById($_GET['id']);

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = null;

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = __DIR__ . "/../uploads/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    if ($blog->update($_GET['id'], $title, $content, $image)) {
        $success = "✅ Post updated successfully.";
        $post = $blog->getById($_GET['id']); // Refresh updated post
    } else {
        $error = "❌ Error updating post.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg rounded-4">
            <div class="card-body p-5">
                <h2 class="text-primary mb-4">✏️ Edit Post</h2>

                <!-- Success/Error Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php elseif (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Edit Form -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title:</label>
                        <input type="text" name="title" class="form-control"
                            value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Content:</label>
                        <textarea name="content" rows="5" class="form-control"
                            required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <?php if (!empty($post['image'])): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Current Image:</label><br>
                            <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image"
                                class="img-thumbnail" style="max-width:200px;">
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Replace Image:</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary px-4">💾 Update Post</button>
                    <a href="index.php" class="btn btn-secondary px-4">⬅ Go Back</a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>