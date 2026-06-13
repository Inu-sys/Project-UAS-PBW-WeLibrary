<?php  
session_start();
require_once "php/access.php";
requireRole(['admin','user']);

if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | LibraryKita</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --bg-body: #f8fafc;
        }
        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            padding: 60px 0;
            border-radius: 0 0 40px 40px;
            color: white;
            margin-bottom: -40px;
        }
        .form-card {
            background: #ffffff;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            position: relative;
            z-index: 10;
        }
        .lock-icon-bg {
            width: 70px;
            height: 70px;
            background: #eef2ff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -60px auto 1.5rem;
            color: var(--primary);
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
            border: 4px solid white;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background-color: white;
        }
        .btn-update {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
            margin-top: 1rem;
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
                            <li><a class="dropdown-item p-3" href="edit-current-user.php">Edit Profile</a></li>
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
            <h1 class="fw-bold mb-2">Security</h1>
            <p class="opacity-75">Secure your account with a new password</p>
        </div>
    </header>

    <div class="container py-5 d-flex justify-content-center">
        <div class="form-card p-4 p-md-5 w-100 shadow-sm" style="max-width: 450px;">
            <div class="lock-icon-bg">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-shield-lock-fill" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.303-2.259.61-3.357.57a.5.5 0 0 0-.446.25c-.177.298-.44.733-.748 1.295-.31.564-.674 1.258-1.014 2.015-.681 1.516-1.34 3.754-1.34 6.13a11.53 11.53 0 0 0 2.072 6.753l.006.01a.5.5 0 0 0 .762.05c.613-.546 1.433-1.229 2.39-1.747a11.393 11.393 0 0 1 3.235-.992 1.343 1.343 0 0 1 2.671 0c1.112.14 2.197.472 3.235.992.957.518 1.777 1.201 2.39 1.747a.5.5 0 0 0 .762-.05l.007-.01A11.53 11.53 0 0 0 16 10.25c0-2.376-.659-4.614-1.34-6.13a15.424 15.424 0 0 0-1.014-2.015c-.308-.562-.571-.997-.748-1.295a.5.5 0 0 0-.446-.25c-1.098.04-2.247-.267-3.357-.57C9.843.265 8.69 0 8 0zm0 5a1.5 1.5 0 0 1 .5 2.915l.385 1.99a.5.5 0 0 1-.491.595h-.788a.5.5 0 0 1-.49-.595l.384-1.99A1.5 1.5 0 0 1 8 5z"/>
                </svg>
            </div>

            <h3 class="text-center fw-bold mb-4">Change Password</h3>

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

            <form action="php/change-password.php" method="post">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" class="form-control" name="current_password" placeholder="Enter current password" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control" name="new_password" placeholder="Min. 8 characters" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" name="confirm_password" placeholder="Repeat new password" required>
                </div>

                <button type="submit" class="btn btn-update w-100 shadow-sm">
                    Update Security Password
                </button>
                
                <div class="text-center mt-3">
                    <a href="edit-current-user.php" class="text-decoration-none small text-muted">Back to Profile</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php } else {
    header("Location: login.php");
    exit;
} ?>