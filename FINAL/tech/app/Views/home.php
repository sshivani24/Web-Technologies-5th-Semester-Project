
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ffffff;
            color: #111111;
            font-family: Arial, sans-serif;
        }

        .site-title {
            font-size: 30px;
            font-weight: 700;
            color: #111111;
        }

        .search-input {
            border: 1px solid #dddddd;
            border-radius: 6px;
            padding: 11px;
        }

        .btn-blue {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid #2563eb;
            padding: 9px 18px;
            border-radius: 6px;
        }

        .btn-blue:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .navigation {
            padding: 15px 0;
            border-top: 1px solid #eeeeee;
            border-bottom: 1px solid #eeeeee;
        }

        .navigation a {
            color: #111111;
            text-decoration: none;
            margin-right: 22px;
            font-size: 15px;
        }

        .navigation a:hover {
            color: #2563eb;
        }

        .welcome-section {
            padding: 45px 0 35px;
        }

        .welcome-section h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .welcome-section p {
            color: #555555;
            line-height: 1.7;
            max-width: 750px;
        }

        .section-heading {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .article-card {
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            background: #ffffff;
            margin-bottom: 20px;
            transition: box-shadow 0.2s ease;
        }

        .article-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .article-card .card-body {
            padding: 25px;
        }

        .article-title {
            font-size: 21px;
            font-weight: 700;
            color: #111111;
            margin-bottom: 12px;
        }

        .article-description {
            color: #555555;
            line-height: 1.7;
        }

        .article-meta {
            font-size: 13px;
            color: #777777;
            margin-bottom: 15px;
        }

        .footer {
            border-top: 1px solid #eeeeee;
            padding: 22px 0;
            margin-top: 40px;
            color: #777777;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Header -->
    <header class="row align-items-center py-4">

        <div class="col-md-6 mb-3 mb-md-0">
            <h1 class="site-title mb-0">Latest Tech News</h1>
        </div>

        <div class="col-md-6">
            <form action="<?= site_url('search') ?>" method="get" class="d-flex gap-2">
                <input
                    type="text"
                    name="q"
                    class="form-control search-input"
                    placeholder="Search technology news..."
                    aria-label="Search news"
                >
                <button type="submit" class="btn btn-blue">Search</button>
            </form>
        </div>

    </header>

    <!-- Navigation -->
    <nav class="navigation">

        <a href="<?= site_url('/') ?>">Home</a>
        <a href="<?= site_url('categories') ?>">Categories</a>

        <?php if (session()->get('logged_in')): ?>

            <a href="<?= site_url('my-articles') ?>">My Articles</a>
            <a href="<?= site_url('logout') ?>">Logout</a>

        <?php else: ?>

            <a href="<?= site_url('login') ?>">Login</a>
            <a href="<?= site_url('register') ?>">Register</a>

        <?php endif; ?>

    </nav>

    <!-- Welcome Section -->
    <section class="welcome-section">

        <h2>Welcome to Latest Tech News</h2>

        <p>
            Stay informed with the latest developments in technology.
            Explore articles about programming, artificial intelligence,
            cybersecurity, software development and emerging innovations.
        </p>

    </section>

    <!-- Latest Articles -->
    <section class="pb-3">

        <h2 class="section-heading">Latest Articles</h2>

        <?php if (!empty($articles)): ?>

            <?php foreach ($articles as $a): ?>

                <div class="card article-card">
                    <div class="card-body">

                        <h3 class="article-title">
                            <?= esc($a['title']) ?>
                        </h3>

                        <p class="article-description">
                            <?= esc(mb_strimwidth(strip_tags($a['content']), 0, 220, '...')) ?>
                        </p>

                        <div class="article-meta">
                            <span>By Shivani</span>
                            <span class="mx-2">|</span>
                            <span>
                                <?= esc(date('d F Y', strtotime($a['created_at']))) ?>
                            </span>
                        </div>

                        <a
                            href="<?= site_url('article/' . $a['id']) ?>"
                            class="btn btn-blue"
                        >
                            Read More
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="text-muted">No published articles yet.</p>

        <?php endif; ?>

    </section>

    <!-- Footer -->
    <footer class="footer">
        <p class="mb-0">Latest Tech News &copy; 2026. All rights reserved.</p>
    </footer>

</div>

</body>
</html>
