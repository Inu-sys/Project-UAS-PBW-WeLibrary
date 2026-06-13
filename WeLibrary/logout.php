<?php 
session_start();

session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging out...</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .logout-container {
            text-align: center;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #4361ee;
        }
        .text-status {
            margin-top: 20px;
            color: #64748b;
            font-size: 1.1rem;
        }
    </style>
    
    <script>
        setTimeout(function(){
            window.location.href = 'login.php?success=You have successfully logged out';
        }, 1200); 
    </script>
</head>
<body>

    <div class="logout-container">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-status">Securing your session and logging out...</p>
    </div>

</body>
</html>