<?php  
session_start();
require_once "php/access.php";
requireAdmin();

# If the admin is logged in
if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {

    # Database Connection File
    include "db_conn.php";

    # Category helper function
    include "php/func-category.php";
    $categories = get_all_categories($conn);

    # author helper function
    include "php/func-author.php";
    $authors = get_all_author($conn);

    # Sticky form values
    $title = isset($_GET['title']) ? $_GET['title'] : '';
    $desc = isset($_GET['desc']) ? $_GET['desc'] : '';
    $category_id = isset($_GET['category_id']) ? $_GET['category_id'] : 0;
    $author_id = isset($_GET['author_id']) ? $_GET['author_id'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book | Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --primary-color: #4361ee;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
        }

        /* Navbar Style (Consistent with Store) */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Hero Header */
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            padding: 70px 0;
            border-radius: 0 0 50px 50px;
            color: white;
            margin-bottom: -50px;
        }

        /* Form Card */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .form-card {
            background: #ffffff;
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            padding: 3.5rem !important;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
            margin-left: 4px;
        }

        .form-control, .form-select {
            border-radius: 15px;
            padding: 12px 18px;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            transition: 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background-color: #fff;
        }

        .btn-submit {
            background: var(--primary-color);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
            color: white;
        }

        .alert { border-radius: 15px; border: none; font-weight: 600; }
        
        .upload-hint {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 5px;
            margin-left: 4px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="admin.php">Admin<span class="text-dark">Panel</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link fw-bold text-dark" href="index.php">Store</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold active" href="add-book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="add-category.php">Add Category</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="add-author.php">Add Author</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_name'])) { ?>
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
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="fw-bold mb-2">Publish New Content</h1>
            <p class="opacity-75">Upload your masterpiece to the digital catalog</p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="form-container">
            <div class="form-card shadow-sm">
                <form action="php/add-book.php" method="post" enctype="multipart/form-data">
                    
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-danger shadow-sm mb-4" role="alert">
                            <?=htmlspecialchars($_GET['error']); ?>
                        </div>
                    <?php } ?>
                    
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success shadow-sm mb-4" role="alert">
                            <?=htmlspecialchars($_GET['success']); ?>
                        </div>
                    <?php } ?>

                    <div class="row">
                        <div class="col-12 mb-4">
                            <label class="form-label">Book Title</label>
                            <input type="text" class="form-control" value="<?=$title?>" name="book_title" placeholder="e.g. The Art of Coding">
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label">Book Description</label>
                            <textarea class="form-control" name="book_description" rows="3" placeholder="Provide a short synopsis..."><?=$desc?></textarea>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Book Author</label>
                            <select name="book_author" class="form-select">
                                <option value="0">Select author</option>
                                <?php if ($authors != 0) {
                                    foreach ($authors as $author) { 
                                        $selected = ($author_id == $author['id']) ? 'selected' : '';
                                        echo "<option value='{$author['id']}' $selected>{$author['name']}</option>";
                                    }
                                } ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Book Category</label>
                            <select name="book_category" class="form-select">
                                <option value="0">Select category</option>
                                <?php if ($categories != 0) {
                                    foreach ($categories as $category) { 
                                        $selected = ($category_id == $category['id']) ? 'selected' : '';
                                        echo "<option value='{$category['id']}' $selected>{$category['name']}</option>";
                                    }
                                } ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Cover Image</label>
                            <input type="file" class="form-control" name="book_cover">
                            <div class="upload-hint">Format: JPG, PNG. (Recommended: 3:4 ratio)</div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Book File (PDF)</label>
                            <input type="file" class="form-control" name="file">
                            <div class="upload-hint">Upload the document file here.</div>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-submit">
                                    Add New Book
                                </button>
                                <a href="admin.php" class="btn btn-link text-decoration-none text-muted small mt-2 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                                    </svg>
                                    Cancel and Return to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

<?php }else{
    header("Location: login.php");
    exit;
} ?>