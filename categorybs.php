
<?php
require 'db.php';

$selectedCategory = $_GET['category'] ?? '';

// Get all categories
$categoryResult = $conn->query(
    "SELECT DISTINCT category FROM articles ORDER BY category"
);

// Get articles for the selected category
if ($selectedCategory !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM articles WHERE category = ? ORDER BY created_at DESC"
    );
    $stmt->bind_param("s", $selectedCategory);
    $stmt->execute();
    $articles = $stmt->get_result();
} else {
    $articles = $conn->query(
        "SELECT * FROM articles ORDER BY created_at DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Categories - NewsWatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="homebs.php">NewsWatch</a>
        <a class="btn btn-outline-light" href="homebs.php">Home</a>
    </div>
</nav>

<div class="container mt-4">

    <h2>News Categories</h2>

    <div class="mb-4">
        <a href="categorybs.php" class="btn btn-secondary mb-2">All News</a>

        <?php while ($cat = $categoryResult->fetch_assoc()): ?>
            <a
                href="categorybs.php?category=<?php echo urlencode($cat['category']); ?>"
                class="btn btn-outline-primary mb-2"
            >
                <?php echo htmlspecialchars($cat['category']); ?>
            </a>
        <?php endwhile; ?>
    </div>

    <h3>
        <?php
        echo $selectedCategory !== ''
            ? htmlspecialchars($selectedCategory) . " News"
            : "Latest News";
        ?>
    </h3>

    <div class="row">
        <?php if ($articles && $articles->num_rows > 0): ?>

            <?php while ($article = $articles->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary">
                                <?php echo htmlspecialchars($article['category']); ?>
                            </span>

                            <h5 class="card-title mt-2">
                                <?php echo htmlspecialchars($article['title']); ?>
                            </h5>

                            <p class="card-text">
                                <?php
                                echo htmlspecialchars(
                                    substr($article['content'], 0, 120)
                                );
                                ?>...
                            </p>

                            <a
                                href="articlebs.php?id=<?php echo (int)$article['id']; ?>"
                                class="btn btn-primary"
                            >
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <p>No articles found in this category yet.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
