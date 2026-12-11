
<?php
// Connect to database
require 'db.php';

// Get all news articles
$sql = "SELECT * FROM articles ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>NewsWatch Home</title>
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

        <a class="nav-link text-white" href="categorybs.php">
            Categories
        </a>

        <a class="nav-link text-white" href="searchbs.php">
            Search
        </a>

        <a class="nav-link text-white" href="loginbs.php">
            Login
        </a>

    </div>
</nav>


<!-- Main Content -->
<div class="container mt-4">

    <!-- Welcome Banner -->
    <div class="p-5 mb-4 bg-secondary text-white rounded">

        <h1>Welcome to NewsWatch!</h1>

        <p>
            Read the latest news, stories and updates.
        </p>

        <a href="add-article.php" class="btn btn-light">
            Add News Article
        </a>

    </div>


    <!-- Latest News -->
    <h2 class="mb-4">Latest News</h2>

    <div class="row">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($article = $result->fetch_assoc()) { ?>

                <div class="col-md-4 col-lg-3 mb-4">

                    <div class="card h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php
                                echo htmlspecialchars($article['title']);
                                ?>
                            </h5>

                            <p class="text-primary">
                                <?php
                                echo htmlspecialchars($article['category']);
                                ?>
                            </p>

                            <p class="card-text">
                                <?php
                                echo htmlspecialchars($article['content']);
                                ?>
                            </p>

                            <a href="articlebs.php?id=<?php echo (int)$article['id']; ?>"
                               class="btn btn-primary">
                                            Read More
                            </a>


                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info">
                    No articles available.
                    Please add your first news article!
                </div>

            </div>

        <?php } ?>

    </div>

</div>


<!-- Footer -->
<footer class="bg-light text-center p-3 mt-4">

    NewsWatch | Copyright 2026

</footer>

</body>
</html>
