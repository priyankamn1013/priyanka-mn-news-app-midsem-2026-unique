
<?php
require 'db.php';

$search = trim($_GET['search'] ?? '');
$articles = null;

if ($search !== '') {
    $keyword = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM articles
         WHERE title LIKE ? OR category LIKE ? OR content LIKE ?
         ORDER BY created_at DESC"
    );

    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();
    $articles = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search News - NewsWatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="homebs.php">NewsWatch</a>
        <a href="homebs.php" class="btn btn-outline-light">Home</a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">Search News</h2>

    <form action="searchbs.php" method="GET" class="d-flex mb-4">
        <input
            type="text"
            name="search"
            class="form-control me-2"
            placeholder="Search news..."
            value="<?php echo htmlspecialchars($search); ?>"
            required
        >
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php if ($search !== ''): ?>

        <h4>Search results for:
            "<?php echo htmlspecialchars($search); ?>"
        </h4>

        <div class="row mt-3">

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
                                    <?php echo htmlspecialchars(substr($article['content'], 0, 120)); ?>...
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
                <p>No matching news articles found.</p>
            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
