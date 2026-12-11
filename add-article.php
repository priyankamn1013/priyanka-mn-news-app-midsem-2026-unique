
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbs.php");
    exit;
}

require 'db.php';
?>

<?php
require 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    $stmt = $conn->prepare(
        "INSERT INTO articles (title, category, content)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $title, $category, $content);

    if ($stmt->execute()) {
        $message = "Article published successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>Add News Article</h2>

    <?php if ($message != "") { ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Article Title</label>
            <input type="text" name="title"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-select" required>
                <option value="">Select Category</option>
                <option value="Technology">Technology</option>
                <option value="Sports">Sports</option>
                <option value="Politics">Politics</option>
                <option value="Business">Business</option>
                <option value="Entertainment">Entertainment</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Article Content</label>
            <textarea name="content" class="form-control"
                      rows="5" required></textarea>
        </div>

        <button type="submit" name="submit"
                class="btn btn-primary">
            Publish Article
        </button>

    </form>

</div>

</body>
</html>
