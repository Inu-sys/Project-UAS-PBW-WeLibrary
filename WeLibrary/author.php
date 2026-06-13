<?php 
session_start();
require_once "php/access.php";
requireRole(['admin','user']);

# If not author ID is set
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

# Database Connection File
include "db_conn.php";

# Book helper function
include "php/func-book.php";
$books = get_books_by_author($conn, $id);

# author helper function
include "php/func-author.php";
$authors = get_all_author($conn);
$current_author = get_author($conn, $id);

# Category helper function
include "php/func-category.php";
$categories = get_all_categories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Author: <?=$current_author['name']?> | LibraryKita</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #7209b7;
            --bg-body: #f8fafc;
        }
        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        /* Hero Author Section (Identik dengan Category) */
        .author-hero {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            padding: 60px 0;
            color: white;
            border-radius: 0 0 40px 40px;
            margin-bottom: 40px;
        }
        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 12px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }
        /* Book Card Style */
        .book-card {
            border: none;
            border-radius: 24px;
            background: #fff;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            overflow: hidden;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .img-wrapper { aspect-ratio: 3/4; overflow: hidden; }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .book-card:hover .img-wrapper img { transform: scale(1.1); }
        
        .badge-cat {
            background: #eef2ff;
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        /* Sidebar Navigation */
        .sidebar-card {
            background: #fff;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            position: sticky;
            top: 100px;
        }
        .nav-link-side {
            padding: 12px 16px;
            border-radius: 12px;
            color: #64748b;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            transition: 0.3s;
        }
        .nav-link-side:hover, .nav-link-side.active {
            background: #f1f5f9;
            color: var(--primary);
        }
        .nav-link-side.active { font-weight: 700; background: #eef2ff; }

        .btn-action { border-radius: 12px; font-weight: 600; padding: 10px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="index.php">We<span class="text-dark">Library</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fw-bold active" href="index.php">Store</a></li>
                    <?php if ($_SESSION['role'] == 'admin') {?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="admin.php">Admin Page</a></li>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" id="userDrop" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['user_name'])?>&background=4361ee&color=fff" width="32" class="rounded-circle me-2">
                            <?=htmlspecialchars($_SESSION['user_name'])?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3" style="border-radius: 15px;">
                            <li><a class="dropdown-item p-3" href="edit-current-user.php">Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item p-3 text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="author-hero">
        <div class="container">
            <a href="index.php" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-chevron-left me-2" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
                Back to Store
            </a>
            <h1 class="display-5 fw-bold mb-0">Author: <?=$current_author['name']?></h1>
            <p class="opacity-75 mt-2">Discover literary works written by <?=$current_author['name']?>.</p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="row">
            <div class="col-lg-3 order-2 order-lg-1 mt-4 mt-lg-0">
                <div class="sidebar-card mb-4">
                    <h6 class="fw-bold mb-3 text-uppercase small text-muted">All Author</h6>
                    <nav>
                        <?php if ($authors != 0) {
                            foreach ($authors as $author) { 
                                $active_auth = ($author['id'] == $id) ? 'active' : ''; ?>
                            <a href="author.php?id=<?=$author['id']?>" class="nav-link-side text-truncate <?=$active_auth?>"><?=$author['name']?></a>
                        <?php } } ?>
                    </nav>
                </div>

                <div class="sidebar-card">
                    <h6 class="fw-bold mb-3 text-uppercase small text-muted">Browse by Categories</h6>
                    <nav>
                        <?php if ($categories != 0) {
                            foreach ($categories as $category) { ?>
                            <a href="category.php?id=<?=$category['id']?>" class="nav-link-side text-truncate"><?=$category['name']?></a>
                        <?php } } ?>
                    </nav>
                </div>
            </div>

            <div class="col-lg-9 order-1 order-lg-2">
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php if ($books == 0){ ?>
                        <div class="col-12 text-center py-5">
                            <div class="bg-white rounded-3 shadow-sm p-5">
                                <img src="img/empty.png" width="120" class="opacity-50 mb-3">
                                <h5 class="text-muted">No books by this author yet.</h5>
                                <a href="index.php" class="btn btn-primary mt-3">Explore Other Authors</a>
                            </div>
                        </div>
                    <?php }else{ 
                        foreach ($books as $book) { ?>
                        <div class="col">
                            <div class="book-card shadow-sm">
                                <div class="img-wrapper">
                                    <img src="uploads/cover/<?=$book['cover']?>" alt="cover">
                                </div>
                                <div class="card-body">
                                    <div class="badge-cat">
                                        <?php foreach($categories as $category){ 
                                            if ($category['id'] == $book['category_id']) {
                                                echo $category['name']; break;
                                            }
                                        } ?>
                                    </div>
                                    <h5 class="fw-bold text-truncate mb-3"><?=$book['title']?></h5>
                                    <div class="d-flex gap-2">
                                        <a href="uploads/files/<?=$book['file']?>" class="btn btn-success btn-action flex-grow-1">Open</a>
                                        <a href="uploads/files/<?=$book['file']?>" class="btn btn-outline-primary btn-action" download="<?=$book['title']?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } 
                    } ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>