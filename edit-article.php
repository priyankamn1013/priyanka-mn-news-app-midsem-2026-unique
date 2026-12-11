
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbs.php");
    exit;
}

require 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    die("Article not found.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title !== '' && $category !== '' && $content !== '') {
        $update = $conn->prepare(
            "UPDATE articles SET title = ?, category = ?, content = ? WHERE id = ?"
        );
        $update->bind_param("sssi", $title, $category, $content, $id);

        if ($update->execute()) {
            header("Location: managebs.php");
            exit;
        } else {
            $message = "Could not update article.";
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Article - NewsWatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4">
        <h2>Edit Article</h2>

        <?php if ($message !== ''): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control mb-3"
                   value="<?php echo htmlspecialchars($article['title']); ?>" required>

            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control mb-3"
                   value="<?php echo htmlspecialchars($article['category']); ?>" required>

            <label class="form-label">Content</label>
            <textarea name="content" class="form-control mb-3" rows="8" required><?php echo htmlspecialchars($article['content']); ?></textarea>

            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="managebs.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
