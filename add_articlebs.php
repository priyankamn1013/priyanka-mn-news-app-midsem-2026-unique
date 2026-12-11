<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Article</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="home.html">NewsWatch</a>
        <a class="nav-link text-white" href="home.html">Home</a>
        <a class="nav-link text-white" href="category.html">Categories</a>
        <a class="nav-link text-white" href="search.html">Search</a>
    </div>
</nav>

<div class="container mt-4">
    <h1>Add / Edit Article</h1>
    <p>Fill in the details to publish a news article.</p>

    <form action="admin.html">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control"
                   placeholder="Enter article title" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" required>
                <option value="">Select category</option>
                <option>Technology</option>
                <option>Health</option>
                <option>Sports</option>
                <option>Education</option>
                <option>Business</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea class="form-control" rows="6"
                      placeholder="Write article content..."
                      required></textarea>
        </div>

        <button type="submit" class="btn btn-dark">Save</button>
        <a href="admin.html" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>