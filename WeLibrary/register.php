<?php  
session_start();

# If the user is logged in
if (!isset($_SESSION['user_id']) &&
    !isset($_SESSION['user_email'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | WeLibrary</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --gradient: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f2f5;
            /* Latar belakang dekoratif modern */
            background-image: 
                radial-gradient(at 0% 100%, rgba(67, 97, 238, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(114, 9, 183, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 28px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
            padding: 3rem !important;
            width: 100%;
            max-width: 500px;
            transition: all 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-5px);
        }

        .header-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            background: var(--gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            box-shadow: 0 8px 16px rgba(67, 97, 238, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.85rem;
            margin-bottom: 0.6rem;
            margin-left: 4px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 18px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background-color: #fff;
        }

        .btn-register {
            background: var(--gradient);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            color: white;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        .btn-register:hover {
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        .alert {
            border-radius: 14px;
            border: none;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive Fix */
        @media (max-width: 576px) {
            .register-card {
                padding: 2rem !important;
            }
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="register-card">
            <div class="header-section">
                <div class="brand-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                        <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm7.5-3a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/>
                    </svg>
                </div>
                <h2 class="fw-bold text-dark">Join WeLibrary</h2>
                <p class="text-muted small">Create an account to start your reading journey</p>
            </div>

            <?php if (isset($_GET['error'])) { ?>
            <div class="alert alert-danger shadow-sm" role="alert">
                <div class="d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-exclamation-circle-fill me-2" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                    </svg>
                    <span><?=htmlspecialchars($_GET['error']); ?></span>
                </div>
            </div>
            <?php } ?>

            <form method="POST" action="php/add-user.php">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" 
                           class="form-control" 
                           name="full_name" 
                           id="full_name"
                           placeholder="Enter your full name"
                           required>
                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email Address</label>
                    <input type="email" 
                           class="form-control" 
                           name="email" 
                           id="exampleInputEmail1"
                           placeholder="name@example.com"
                           required>
                </div>

                <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           name="password" 
                           id="exampleInputPassword1"
                           placeholder="Min. 8 characters"
                           required>
                </div>

                <button type="submit" class="btn btn-register">
                    Create Account
                </button>

                <div class="login-link">
                    Already have an account? <a href="login.php">Sign in here</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php }else{
    header("Location: user.php");
    exit;
} ?>