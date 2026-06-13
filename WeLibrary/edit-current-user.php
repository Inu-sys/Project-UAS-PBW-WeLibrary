<?php  
session_start();
require_once "php/access.php";
requireRole(['admin','user']);

# If the user is logged in
if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {

    $id = $_SESSION['user_id'];

    # Database Connection File
    include "db_conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | LibraryKita</title>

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

        /* Navbar Style (Same as Index) */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Hero Header (Consistent with Store Style) */
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            padding: 60px 0;
            border-radius: 0 0 50px 50px;
            color: white;
            margin-bottom: -40px;
        }

        /* Profile Card */
        .profile-container {
            max-width: 500px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            padding: 2.5rem !important;
        }

        .avatar-wrapper {
            width: 90px;
            height: 90px;
            background: white;
            padding: 5px;
            border-radius: 50%;
            margin: -70px auto 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .avatar-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 700;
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
            transition: 0.3s;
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

        .action-links {
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .action-links a {
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .modal-content {
            border-radius: 24px;
            border: none;
            padding: 1rem;
        }

        .alert {
            border-radius: 14px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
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
                    <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Store</a></li>
                    <?php if ($_SESSION['role'] == 'admin') {?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="admin.php">Admin Page</a></li>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['user_name'])?>&background=4361ee&color=fff" width="32" class="rounded-circle me-2">
                            <?=htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3" style="border-radius: 15px;">
                            <li><a class="dropdown-item p-3" href="edit-profile.php">My Profile</a></li>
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
            <h1 class="fw-bold mb-2">Account Settings</h1>
            <p class="opacity-75">Update your personal information below</p>
        </div>
    </header>

    <div class="container">
        <div class="profile-container">
            <div class="profile-card shadow-sm">
                <div class="avatar-wrapper">
                    <div class="avatar-circle">
                        <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                    </div>
                </div>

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

                <form action="php/edit-current-user.php" method="post">
                    <input type="text" value="<?=$_SESSION['user_id'] ?>" hidden name="user_id">

                    <div class="mb-4">
                        <label class="form-label">Full Name / Username</label>
                        <input type="text" 
                               class="form-control"
                               value="<?=$_SESSION['user_name'] ?>" 
                               name="user_name"
                               placeholder="Your display name">
                    </div>

                    <button type="submit" class="btn btn-update w-100">
                        Update Profile
                    </button>

                    <div class="action-links d-flex justify-content-center align-items-center gap-2">
                        <a href="change-password.php" class="text-primary">Change Password</a>
                        <span class="text-muted opacity-25">|</span>
                        <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#confirmation">Delete Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor" class="bi bi-exclamation-octagon" viewBox="0 0 16 16">
                            <path d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353L4.54.146zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1H5.1z"/>
                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                        </svg>
                    </div>
                    <h4 class="fw-bold text-dark">Are you sure?</h4>
                    <p class="text-muted">This will permanently delete your account. This action cannot be undone.</p>
                    <div class="d-flex gap-2 mt-4">
                        <button type="button" class="btn btn-light flex-grow-1 py-2 rounded-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <a href="php/delete-current-user.php" class="btn btn-danger flex-grow-1 py-2 rounded-3 fw-bold">Delete Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php }else{
    header("Location: login.php");
    exit;
} ?>