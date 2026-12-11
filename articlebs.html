
<?php
require 'db.php';

// Get the article ID from the URL
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Find the selected article
    $stmt = $conn->prepare(
        "SELECT * FROM articles WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $article = $result->fetch_assoc();

    $stmt->close();

} else {
    $article = null;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>News Article - NewsWatch</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand bg-dark navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="homebs.php">
            NewsWatch
        </a>

        <a class="nav-link text-white" href="homebs.php">
            Home
        </a>

    </div>
</nav>


<!-- Article Content -->
<div class="container mt-5">

    <?php if ($article) { ?>

        <h1 class="mb-3">
            <?php echo htmlspecialchars($article['title']); ?>
        </h1>

        <p class="text-primary">
            Category:
            <?php echo htmlspecialchars($article['category']); ?>
        </p>

        <hr>

        <div class="fs-5">
            <?php
            echo nl2br(htmlspecialchars($article['content']));
            ?>
        </div>

        <hr>

        <a href="homebs.php" class="btn btn-primary">
            Back to Home
        </a>

    <?php } else { ?>

        <div class="alert alert-warning">
            Sorry! Article not found.
        </div>

        <a href="homebs.php" class="btn btn-primary">
            Back to Home
        </a>

    <?php } ?>

</div>


<!-- Footer -->
<footer class="bg-light text-center p-3 mt-5">
    NewsWatch | Copyright 2026
</footer>

</body>
</html>
