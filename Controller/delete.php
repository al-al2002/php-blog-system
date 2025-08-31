<?php

require __DIR__ . '/../database.php';
require __DIR__ . '/../blog.php';


$db = (new database())->connect();
$blog = new blog($db);


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    //get posts to delete its image
    $post = $blog->getById($id);
    if ($post && $blog->delete($id)) {
        if (!empty($post['image']) && file_exists(__DIR__ . "/../uploads/" . $post['image'])) {
            unlink(__DIR__ . "/../uploads/" . $post['image']);
        }
        echo "Post deleted successfully.";
        header("Location: index.php");
    } else {
        echo "Error deleting post.";
    }



}

echo "<br><a href='../index.php'>Go Back</a></br>";
?>