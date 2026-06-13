<?php  
session_start();
require_once "php/access.php";
requireAdmin();

# If the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    # Database Connection File
    include "db_conn.php";

    # Helper functions
    include "php/func-book.php";
    $books = get_all_books($conn);
    include "php/func-author.php";
    $authors = get_all_author($conn);
    include "php/func-category.php";
    $categories = get_all_categories($conn);
    include "php/func-user.php";
    $users = get_all_user($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | LibraryKita</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root {
            --primary-color: #4361ee;
            --bg-body: #f8fafc;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Hero Header */
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            padding: 60px 0 100px;
            border-radius: 0 0 50px 50px;
            color: white;
        }

        /* Stats Cards */
        .stat-container {
            margin-top: -60px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 24px;
            border: none;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }

        /* Tabs Styling */
        .nav-pills .nav-link {
            border-radius: 12px;
            padding: 12px 25px;
            color: #64748b;
            font-weight: 600;
            transition: 0.3s;
        }
        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
            box-shadow: 0 8px 15px rgba(67, 97, 238, 0.2);
        }

        /* Table Styling */
        .data-card {
            background: #ffffff;
            border-radius: 24px;
            border: none;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }

        .table thead th {
            background-color: #f8fafc;
            border: none;
            color: #64748b;
            text-uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 15px;
        }

        .book-cover-sm {
            width: 45px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn-action {
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .search-bar {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #e2e8f0;
            background: #fff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="admin.php">Admin<span class="text-dark">Page</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Store</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['user_name'])?>&background=4361ee&color=fff" width="32" class="rounded-circle me-2">
                            <?=htmlspecialchars($_SESSION['user_name'])?>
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
            <h1 class="display-6 fw-bold mb-2">Management Dashboard</h1>
            <p class="opacity-75">Control your library assets and user access</p>
        </div>
    </header>

    <div class="container">
        <div class="row g-4 stat-container text-center">
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="fw-bold text-primary mb-0"><?=($books == 0) ? 0 : count($books)?></h2>
                    <span class="text-muted small fw-bold text-uppercase">Total Books</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="fw-bold text-success mb-0"><?=($categories == 0) ? 0 : count($categories)?></h2>
                    <span class="text-muted small fw-bold text-uppercase">Categories</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="fw-bold text-warning mb-0"><?=($authors == 0) ? 0 : count($authors)?></h2>
                    <span class="text-muted small fw-bold text-uppercase">Authors</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="fw-bold text-info mb-0"><?=($users == 0) ? 0 : count($users)?></h2>
                    <span class="text-muted small fw-bold text-uppercase">Active Users</span>
                </div>
            </div>
        </div>

        <div class="data-card mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#books">Books</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#categories">Categories</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#authors">Authors</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#users">Users</button></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="add-book.php" class="btn btn-primary rounded-pill px-4 shadow-sm">+ Add Book</a>
                </div>
            </div>

            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger border-0 rounded-3 small mb-4"><?=htmlspecialchars($_GET['error']); ?></div>
            <?php } ?>
            <?php if (isset($_GET['success'])) { ?>
                <div class="alert alert-success border-0 rounded-3 small mb-4"><?=htmlspecialchars($_GET['success']); ?></div>
            <?php } ?>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="books">
                    <?php if ($books == 0) { ?>
                        <div class="alert alert-light text-center p-5">No books found.</div>
                    <?php } else { ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Book Detail</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=0; foreach($books as $book) { $i++; ?>
                                <tr>
                                    <td><?=$i?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="uploads/cover/<?=$book['cover']?>" class="book-cover-sm me-3">
                                            <div>
                                                <div class="fw-bold mb-0"><?=$book['title']?></div>
                                                <small class="text-muted">ID: #<?=$book['id']?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php foreach($authors as $author){ if($author['id']==$book['author_id']) echo $author['name']; } ?>
                                    </td>
                                    <td>
                                        <?php foreach($categories as $category){ if($category['id']==$book['category_id']) echo $category['name']; } ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit-book.php?id=<?=$book['id']?>" class="btn btn-light btn-action text-primary">Edit</a>
                                            <a href="php/delete-book.php?id=<?=$book['id']?>" class="btn btn-light btn-action text-danger">Del</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } ?>
                </div>

                <div class="tab-pane fade" id="categories">
                    <div class="d-flex justify-content-end mb-3"><a href="add-category.php" class="btn btn-sm btn-outline-primary">+ New Category</a></div>
                    <table class="table align-middle">
                        <thead><tr><th>#</th><th>Name</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php $j=0; foreach($categories as $cat) { $j++; ?>
                            <tr>
                                <td><?=$j?></td>
                                <td class="fw-bold"><?=$cat['name']?></td>
                                <td>
                                    <a href="edit-category.php?id=<?=$cat['id']?>" class="btn btn-light btn-action text-primary">Edit</a>
                                    <a href="php/delete-category.php?id=<?=$cat['id']?>" class="btn btn-light btn-action text-danger">Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="authors">
                    <div class="d-flex justify-content-end mb-3"><a href="add-author.php" class="btn btn-sm btn-outline-primary">+ New Author</a></div>
                    <table class="table align-middle">
                        <thead><tr><th>#</th><th>Author Name</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php $k=0; foreach($authors as $auth) { $k++; ?>
                            <tr>
                                <td><?=$k?></td>
                                <td class="fw-bold"><?=$auth['name']?></td>
                                <td>
                                    <a href="edit-author.php?id=<?=$auth['id']?>" class="btn btn-light btn-action text-primary">Edit</a>
                                    <a href="php/delete-author.php?id=<?=$auth['id']?>" class="btn btn-light btn-action text-danger">Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="users">
                    <table class="table align-middle">
                        <thead><tr><th>#</th><th>User Name</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php $u=0; foreach($users as $user) { $u++; ?>
                            <tr>
                                <td><?=$u?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=<?=urlencode($user['full_name'])?>&size=32" class="rounded-circle me-2">
                                        <span class="fw-bold"><?=$user['full_name']?></span>
                                    </div>
                                </td>
                                <td>
                                    <a href="admin-edit-user.php?id=<?=$user['id']?>" class="btn btn-light btn-action text-primary">Edit</a>
                                    <a href="php/delete-user.php?id=<?=$user['id']?>" class="btn btn-light btn-action text-danger">Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php } else { header("Location: login.php"); exit; } ?>