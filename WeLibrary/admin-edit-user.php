<?php  
session_start();
require_once "php/access.php";
requireAdmin();

# If the admin is logged in
if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {
    
    # If author ID is not set
    if (!isset($_GET['id'])) {
        #Redirect to admin.php page
        header("Location: admin.php");
        exit;
    }

    $id = $_GET['id'];

    # Database Connection File
    include "db_conn.php";

    # author helper function
    include "php/func-user.php";
    $user = get_user($conn, $id);
    
    # If the ID is invalid
    if ($user == 0) {
        #Redirect to admin.php page
        header("Location: admin.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Admin Panel</title>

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
            padding: 60px 0;
            border-radius: 0 0 50px 50px;
            color: white;
            margin-bottom: -40px;
        }

        /* Form Card Styling */
        .profile-container {
            max-width: 500px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .form-card {
            background: #ffffff;
            border-radius: 28px;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.07);
            padding: 2.5rem !important;
        }

        .avatar-preview-wrapper {
            width: 100px;
            height: 100px;
            background: white;
            padding: 5px;
            border-radius: 50%;
            margin: -80px auto 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .avatar-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
            margin-left: 4px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 18px;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            transition: 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background-color: #fff;
        }

        .btn-update {
            background: var(--primary-color);
            border: none;
            border-radius: 14px;
            padding: 14px;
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

        .alert {
            border-radius: 14px;
            border: none;
            font-weight: 600;
            font-size: 0.85rem;
        }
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
                    <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Store</a></li>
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
            <h1 class="fw-bold mb-2">User Management</h1>
            <p class="opacity-75">Modify information for User ID: #<?=$user['id']?></p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="profile-container">
            <div class="form-card shadow-sm">
                <div class="avatar-preview-wrapper">
                    <div class="avatar-circle">
                        <img src="https://ui-avatars.com/api/?name=<?=urlencode($user['full_name'])?>&background=E9ECEF&color=4361ee&size=128" class="w-100" alt="user">
                    </div>
                </div>

                <div class="text-center mb-4">
                    <h3 class="fw-bold">Edit Profile</h3>
                    <p class="text-muted small">Update full name for the selected user</p>
                </div>

                <form action="php/edit-user.php" method="post">
                    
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

                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" 
                               value="<?=$user['id'] ?>" 
                               hidden 
                               name="user_id">

                        <input type="text" 
                               class="form-control"
                               value="<?=$user['full_name'] ?>" 
                               name="user_name"
                               placeholder="Enter full name"
                               required>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-update">
                            Update Information
                        </button>
                        <a href="admin.php" class="btn btn-link text-decoration-none text-muted small">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                            </svg>
                            Back to Dashboard
                        </a>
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