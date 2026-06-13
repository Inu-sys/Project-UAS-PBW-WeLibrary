<?php 
session_start();
require_once "php/access.php";
requireRole(['admin','user']);

# Database Connection File
include "db_conn.php";
include "php/func-book.php";
$books = get_all_books($conn);
include "php/func-author.php";
$authors = get_all_author($conn);
include "php/func-category.php";
$categories = get_all_categories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeLibrary | Premium Reading Experience</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --accent-color: #4cc9f0;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
        }

        /* Navbar Style */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Hero Header */
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            padding: 80px 0;
            border-radius: 0 0 50px 50px;
            color: white;
            margin-bottom: -60px;
        }

        /* Search Bar Modern */
        .search-container {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }
        .search-input {
            border-radius: 20px;
            padding: 20px 30px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            font-size: 1.1rem;
        }
        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 15px;
            padding: 10px 25px;
            background: var(--primary-color);
        }

        /* Book Card Style */
        .book-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: #fff;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .img-wrapper {
            aspect-ratio: 3/4;
            overflow: hidden;
        }
        .book-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .book-card:hover img { transform: scale(1.08); }

        .card-body { padding: 1.5rem; }
        .book-title { font-weight: 700; font-size: 1.15rem; line-height: 1.3; margin-bottom: 8px; }
        
        /* Category Badges */
        .badge-cat {
            background: #eef2ff;
            color: #4361ee;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Sidebar Styling */
        .sidebar-box {
            background: #fff;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }
        .nav-link-side {
            padding: 12px 18px;
            border-radius: 14px;
            color: #64748b;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            transition: 0.3s;
        }
        .nav-link-side:hover, .nav-link-side.active {
            background: #f1f5f9;
            color: var(--primary-color);
        }

        .btn-view { background: #10b981; border: none; color: white; border-radius: 12px; }
        .btn-save { background: var(--primary-color); border: none; color: white; border-radius: 12px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-primary" href="index.php">We<span class="text-dark">Library</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fw-bold active" href="index.php">Store</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="admin.php">Admin Page</a></li>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" id="userMenu" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['user_name'])?>&background=4361ee&color=fff" width="32" class="rounded-circle me-2">
                            <?=htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 15px;">
                            <li><a class="dropdown-item p-3" href="edit-current-user.php">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item p-3 text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Your Digital Library Hub</h1>
            <p class="opacity-75 mb-5">Access thousands of books anywhere, anytime.</p>
        </div>
    </header>

    <div class="container">
        <div class="search-container">
            <form action="search.php" method="get">
                <div class="position-relative">
                    <input type="text" name="key" class="form-control search-input" placeholder="Search title, author, or genre...">
                    <button class="btn btn-primary search-btn fw-bold shadow">Search</button>
                </div>
            </form>
        </div>

        <div class="row mt-5 pt-4">
            <div class="col-lg-3">
                <div class="sidebar-box mb-4">
                    <h6 class="fw-bold mb-4 text-uppercase small text-muted">Categories</h6>
                    <nav>
                        <a href="index.php" class="nav-link-side active">All Collection</a>
                        <?php if ($categories != 0) {
                            foreach ($categories as $category) { ?>
                            <a href="category.php?id=<?=$category['id']?>" class="nav-link-side text-truncate"><?=$category['name']?></a>
                        <?php } } ?>
                    </nav>
                </div>

                <div class="sidebar-box">
                    <h6 class="fw-bold mb-4 text-uppercase small text-muted">Featured Authors</h6>
                    <nav>
                        <?php if ($authors != 0) {
                            foreach ($authors as $author) { ?>
                            <a href="author.php?id=<?=$author['id']?>" class="nav-link-side text-truncate"><?=$author['name']?></a>
                        <?php } } ?>
                    </nav>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php if ($books == 0){ ?>
                        <div class="col-12 text-center py-5">
                            <img src="img/empty.png" width="120" class="opacity-50">
                            <p class="mt-3 text-muted">No books available right now.</p>
                        </div>
                    <?php } else {
                        foreach ($books as $book) { ?>
                        <div class="col">
                            <div class="book-card h-100">
                                <div class="img-wrapper">
                                    <img src="uploads/cover/<?=$book['cover']?>" alt="cover">
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <?php foreach($categories as $category){ 
                                            if ($category['id'] == $book['category_id']) {
                                                echo '<span class="badge-cat">' . $category['name'] . '</span>';
                                                break;
                                            }
                                        } ?>
                                    </div>
                                    <h5 class="book-title text-truncate"><?=$book['title']?></h5>
                                    <p class="text-muted small mb-3">By 
                                        <?php foreach($authors as $author){ 
                                            if ($author['id'] == $book['author_id']) {
                                                echo $author['name']; break;
                                            }
                                        } ?>
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="uploads/files/<?=$book['file']?>" class="btn btn-view flex-grow-1 py-2 shadow-sm">
                                            View
                                        </a>
                                        <a href="uploads/files/<?=$book['file']?>" class="btn btn-save p-2 shadow-sm" download="<?=$book['title']?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } } ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-5 text-center text-muted border-top bg-white">
        <div class="container">
            <p class="mb-0">&copy; 2026 WeLibrary. Projects UAS PBW.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>