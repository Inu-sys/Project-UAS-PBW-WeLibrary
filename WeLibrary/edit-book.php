<?php  
session_start();
require_once "php/access.php";
requireAdmin();

# If the admin is logged in
if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {

    # If book ID is not set
    if (!isset($_GET['id'])) {
        header("Location: admin.php");
        exit;
    }

    $id = $_GET['id'];

    # Database Connection File
    include "db_conn.php";

    # Book helper function
    include "php/func-book.php";
    $book = get_book($conn, $id);
    
    # If the ID is invalid
    if ($book == 0) {
        header("Location: admin.php");
        exit;
    }

    # Category helper function
    include "php/func-category.php";
    $categories = get_all_categories($conn);

    # author helper function
    include "php/func-author.php";
    $authors = get_all_author($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book: <?=$book['title']?> | Admin Panel</title>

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

        /* Navbar Style (Consistent with Index) */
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

        /* Form Card Styling */
        .form-container {
            max-width: 850px;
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

        .btn-update {
            background: var(--primary-color);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
            color: white;
        }

        .asset-preview {
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 12px;
            display: inline-block;
            font-size: 0.8rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            margin-top: 8px;
            transition: 0.2s;
        }

        .asset-preview:hover {
            background: #e2e8f0;
            color: #3f37c9;
        }

        .alert { border-radius: 15px; border: none; font-weight: 600; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="admin.php">Admin<span class="text-dark">Page</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link fw-bold text-dark" href="index.php">Store</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="add-book.php">Add Book</a></li>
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
            <h1 class="fw-bold mb-2">Update Content</h1>
            <p class="opacity-75">Modifying: <strong><?=htmlspecialchars($book['title'])?></strong></p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="form-container">
            <div class="form-card shadow-sm">
                <form action="php/edit-book.php" method="post" enctype="multipart/form-data">
                    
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

                    <input type="text" hidden value="<?=$book['id']?>" name="book_id">

                    <div class="row">
                        <div class="col-12 mb-4">
                            <label class="form-label">Book Title</label>
                            <input type="text" class="form-control" value="<?=$book['title']?>" name="book_title" placeholder="Enter book title">
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label">Book Description</label>
                            <textarea class="form-control" name="book_description" rows="3" placeholder="Provide a synopsis..."><?=$book['description']?></textarea>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Book Author</label>
                            <select name="book_author" class="form-select">
                                <option value="0">Select author</option>
                                <?php if ($authors != 0) {
                                    foreach ($authors as $author) { 
                                        $selected = ($book['author_id'] == $author['id']) ? "selected" : "";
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
                                        $selected = ($book['category_id'] == $category['id']) ? "selected" : "";
                                        echo "<option value='{$category['id']}' $selected>{$category['name']}</option>";
                                    }
                                } ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Change Cover Image</label>
                            <input type="file" class="form-control" name="book_cover">
                            <input type="text" hidden value="<?=$book['cover']?>" name="current_cover">
                            <a href="uploads/cover/<?=$book['cover']?>" class="asset-preview" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-image me-1" viewBox="0 0 16 16"><path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/><path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/></svg>
                                View Current Cover
                            </a>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Change E-Book File (PDF)</label>
                            <input type="file" class="form-control" name="file">
                            <input type="text" hidden value="<?=$book['file']?>" name="current_file">
                            <a href="uploads/files/<?=$book['file']?>" class="asset-preview" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-file-earmark-pdf me-1" viewBox="0 0 16 16"><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/><path d="M4.603 12.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.68 7.68 0 0 1 1.482-.645 19.697 19.697 0 0 0 1.062-2.227 7.269 7.269 0 0 1-.43-1.295c-.086-.4-.119-.796-.046-1.136.075-.354.274-.672.65-.823.192-.077.4-.12.602-.077a.7.7 0 0 1 .477.365c.15.243.163.561.126.892-.04.345-.145.723-.309 1.13l-.039.098c-.128.322-.306.72-.513 1.154.513 1.154 1.152 2.126 1.832 2.872.247.27.51.512.793.705.434.296.845.42 1.144.402.213-.01.396-.092.483-.243a.642.642 0 0 0 .078-.344c-.002-.19-.053-.417-.181-.716a1.18 1.18 0 0 1-.141-.482c.005-.133.056-.27.135-.385.127-.184.343-.271.554-.26a.548.548 0 0 1 .401.213c.144.175.203.447.18.751-.04.532-.236 1.103-.591 1.547-.366.456-.881.714-1.442.748a2.52 2.52 0 0 1-.596-.013c-.436-.057-.883-.212-1.32-.46-.35-.2-.684-.46-1.006-.763a15.016 15.016 0 0 1-2.454-2.812 8.444 8.444 0 0 1-1.282 1.48c-.463.456-.91.801-1.353 1.026-.445.226-.887.314-1.312.246zm2.352-2.153c.106.126.208.242.308.346.33.344.64.6.93.766.191.108.357.17.507.19.141.018.257-.006.346-.07.087-.063.14-.153.155-.26.015-.107-.01-.223-.074-.352a1.056 1.056 0 0 0-.251-.35c-.218-.215-.515-.461-.885-.724a15.424 15.424 0 0 0-1.039 1.1zm9.648-2.155c.013.01.025.02.037.03-.013-.01-.025-.02-.037-.03zm-10.215 1.1a12.186 12.186 0 0 1-.571.517l-.145.12c-.225.18-.426.313-.598.401a.754.754 0 0 1-.416.12.56.56 0 0 1-.26-.067c-.08-.046-.15-.125-.213-.236-.064-.11-.088-.236-.073-.352.016-.118.064-.236.143-.346.079-.11.189-.203.328-.27.14-.067.323-.115.513-.146.2-.031.432-.031.696.002.264.032.561.096.89.192l.142.046c.106.03.21.066.315.105a3.473 3.473 0 0 1-.412.083zM8.16 5.1c.01-.115.01-.213 0-.301-.01-.088-.035-.15-.078-.184a.193.193 0 0 0-.107-.042c-.039-.004-.085.006-.134.035a.148.148 0 0 0-.073.067c-.04.067-.06.162-.063.284 0 .122.016.27.043.44.028.17.065.367.112.589a12.784 12.784 0 0 0 .3-.988z"/></svg>
                                View Current PDF
                            </a>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-update">
                                    Apply Changes
                                </button>
                                <a href="admin.php" class="btn btn-link text-decoration-none text-muted small mt-2 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                                    </svg>
                                    Back to Admin Dashboard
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