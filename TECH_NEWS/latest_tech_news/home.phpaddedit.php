
<!DOCTYPE html>
<html>
<head>
    <title>Add/Edit Article - Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

    <!-- Website Heading -->
    <h1 class="mt-3">Latest Tech News</h1>

    <hr>

    <!-- Page Heading -->
    <h2>Add / Edit Article</h2>

    <p>Enter the article details below.</p>

    <hr>

    <!-- Article Form -->
    <div class="card mb-3">
        <div class="card-body">

            <form action="#" method="post">

                <!-- Article Title -->
                <div class="mb-3">
                    <label class="form-label">Article Title</label>

                    <input type="text" class="form-control"
                           placeholder="Enter article title" required>
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select class="form-select" required>
                        <option value="">Select Category</option>
                        <option>Artificial Intelligence</option>
                        <option>Programming</option>
                        <option>Cybersecurity</option>
                        <option>Technology</option>
                    </select>
                </div>

                <!-- Headline -->
                <div class="mb-3">
                    <label class="form-label">Headline</label>

                    <input type="text" class="form-control"
                           placeholder="Enter article headline" required>
                </div>

                <!-- Article Content -->
                <div class="mb-3">
                    <label class="form-label">Article Content</label>

                    <textarea class="form-control" rows="5"
                              placeholder="Enter article content" required></textarea>
                </div>

                <!-- Author Name -->
                <div class="mb-3">
                    <label class="form-label">Author Name</label>

                    <input type="text" class="form-control"
                           placeholder="Enter author name" required>
                </div>

                <!-- Published Date -->
                <div class="mb-3">
                    <label class="form-label">Published Date</label>

                    <input type="date" class="form-control" required>
                </div>

                <!-- Image Upload -->
                <div class="mb-3">
                    <label class="form-label">Upload Image</label>

                    <input type="file" class="form-control"
                           accept="image/*">
                </div>

                <!-- Buttons -->
                <button type="submit" class="btn btn-primary">
                    Save Article
                </button>

                <button type="reset" class="btn btn-secondary">
                    Discard
                </button>

            </form>

        </div>
    </div>

    <hr>

    <!-- Footer -->
    <p>Latest Tech News | 2026</p>

</div>

</body>
</html>
