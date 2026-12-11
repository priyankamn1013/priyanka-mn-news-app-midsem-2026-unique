
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbs.php");
    exit;
}

require 'db.php';

$result = $conn->query(
    "SELECT * FROM articles ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Articles - NewsWatch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="homebs.php">NewsWatch</a>
        <a class="nav-link text-white" href="homebs.php">Home</a>
        <a class="nav-link text-white" href="categorybs.php">Categories</a>
        <a class="nav-link text-white" href="searchbs.php">Search</a>
    </div>
</nav>

<div class="container mt-4">

    <h1>Manage Articles</h1>
    <p>View, edit or delete news articles.</p>

    <a href="add-article.php" class="btn btn-dark mb-3">
        + Add Article
    </a>

    <a href="logout.php" class="btn btn-danger mb-3">
        Logout
    </a>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr class="table-secondary">
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($article = $result->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?php echo (int)$article['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($article['title']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($article['category']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($article['created_at']); ?>
                        </td>

                        <td>
                            <a href="edit-article.php?id=<?php echo (int)$article['id']; ?>"
                               class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="delete-article.php"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this article?');">

                                <input type="hidden"
                                       name="id"
                                       value="<?php echo (int)$article['id']; ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" class="text-center">
                        No articles found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
