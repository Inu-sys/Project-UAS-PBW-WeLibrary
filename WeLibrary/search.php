<?php 
session_start();
require_once "php/access.php";
requireRole(['admin','user']);

if (!isset($_GET['key']) || empty($_GET['key'])) {
    header("Location: index.php");
    exit;
}
$key = $_GET['key'];

include "db_conn.php";

include "php/func-book.php";
$books = search_books($conn, $key);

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
    <title>Search Results: "<?=$key?>" | LibraryKita</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="css/style.css">
    
    <style>
        :root {
            --primary: #4361ee;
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

        .search-hero {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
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
        .empty-state {
            background: #fff;
            border-radius: 24px;
            padding: 5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }
        .btn-action { border-radius: 12px; font-weight: 600; padding: 10px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="index.php">We<span class="text-dark">Library</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fw-bold active" href="index.php">Store</a></li>
                    <?php if ($_SESSION['role'] == 'admin') {?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="admin.php">Admin Page</a></li>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" id="navbarDropdown" data-bs-toggle="dropdown">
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

    <header class="search-hero">
        <div class="container">
            <a href="index.php" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Back to Store
            </a>
            <h1 class="display-5 fw-bold mb-0">Search Results</h1>
            <p class="opacity-75 mt-2">Showing matches for: <span class="fw-bold text-white border-bottom border-2">"<?=htmlspecialchars($key)?>"</span></p>
        </div>
    </header>

    <div class="container pb-5">
        <?php if ($books == 0){ ?>
            <div class="empty-state text-center">
                <img src="img/empty-search.png" width="150" class="opacity-50 mb-4" style="filter: grayscale(1);">
                <h3 class="fw-bold text-dark">No matches found</h3>
                <p class="text-muted">The key <b>"<?=htmlspecialchars($key)?>"</b> didn't match any records in our database.</p>
                <a href="index.php" class="btn btn-primary mt-3 px-4 py-2 rounded-pill fw-bold shadow">Try another keyword</a>
            </div>
        <?php }else{ ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <?php foreach ($books as $book) { ?>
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
                            <h5 class="fw-bold text-truncate mb-1"><?=$book['title']?></h5>
                            <p class="small text-muted mb-3">By 
                                <?php foreach($authors as $author){ 
                                    if ($author['id'] == $book['author_id']) {
                                        echo $author['name']; break;
                                    }
                                } ?>
                            </p>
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
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>