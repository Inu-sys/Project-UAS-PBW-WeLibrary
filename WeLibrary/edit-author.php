<?php  
session_start();
require_once "php/access.php";
requireAdmin();

if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
    
    if (!isset($_GET['id'])) {
        header("Location: admin.php");
        exit;
    }

    $id = $_GET['id'];
    include "db_conn.php";
    include "php/func-author.php";
    $author = get_author($conn, $id);
    
    if ($author == 0) {
        header("Location: admin.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Author | Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root { --primary-color: #4361ee; --bg-body: #f8fafc; }
        body { background-color: var(--bg-body); font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; }
        .navbar { background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        .hero-section { background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%); padding: 60px 0; border-radius: 0 0 50px 50px; color: white; margin-bottom: -40px; }
        .form-container { max-width: 500px; margin: 0 auto; position: relative; z-index: 10; }
        .form-card { background: #ffffff; border-radius: 28px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.07); padding: 3rem !important; }
        .icon-badge { width: 70px; height: 70px; background: white; padding: 5px; border-radius: 20px; margin: -75px auto 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center; }
        .icon-circle { width: 100%; height: 100%; border-radius: 16px; background: #eef2ff; display: flex; align-items: center; justify-content: center; color: var(--primary-color); }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #64748b; margin-bottom: 8px; }
        .form-control { border-radius: 14px; padding: 12px 18px; border: 2px solid #e2e8f0; background-color: #f8fafc; transition: 0.3s ease; }
        .form-control:focus { border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1); background-color: #fff; }
        .btn-update { background: var(--primary-color); border: none; border-radius: 14px; padding: 14px; font-weight: 700; color: white; transition: 0.3s; box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2); width: 100%; margin-top: 10px; }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3); color: white; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="admin.php">Admin<span class="text-dark">Page</span></a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link fw-bold text-dark" href="index.php">Store</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="fw-bold mb-2">Edit Author</h1>
            <p class="opacity-75">Update information for: <strong><?=$author['name']?></strong></p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="form-container">
            <div class="form-card shadow-sm">
                <div class="icon-badge">
                    <div class="icon-circle"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-gear" viewBox="0 0 16 16"><path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm.256 7a4.474 4.474 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10c.26 0 .507.009.74.025.226-.341.496-.65.804-.918C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4s1 1 1 1h5.256Zm6.744-1a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z"/></svg></div>
                </div>

                <form action="php/edit-author.php" method="post">
                    <?php if (isset($_GET['error'])) { ?> <div class="alert alert-danger shadow-sm mb-4 small"><?=htmlspecialchars($_GET['error']); ?></div> <?php } ?>
                    <?php if (isset($_GET['success'])) { ?> <div class="alert alert-success shadow-sm mb-4 small"><?=htmlspecialchars($_GET['success']); ?></div> <?php } ?>

                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" value="<?=$author['id'] ?>" hidden name="author_id">
                        <input type="text" class="form-control" value="<?=$author['name'] ?>" name="author_name" required>
                    </div>

                    <button type="submit" class="btn btn-update">Save Changes</button>
                    <div class="text-center mt-3"><a href="admin.php" class="btn btn-link text-decoration-none text-muted small">Back to Dashboard</a></div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php } else { header("Location: login.php"); exit; } ?>