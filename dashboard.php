<?php session_start(); 
if(!isset($_SESSION['auth']))
    {
    header("Location: login.php");
    exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Login System</span>
            <div>
                <span class="navbar-text text-white me-3">Welcome, <strong><?php echo htmlspecialchars($_SESSION['auth'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4">Dashboard</h2>
                        <p class="card-text lead">
                            Hello, <strong><?php echo htmlspecialchars($_SESSION['auth'], ENT_QUOTES, 'UTF-8'); ?></strong>!
                        </p>
                        <p class="card-text">You have successfully logged in to your account.</p>
                        <hr>
                        <div class="alert alert-info" role="alert">
                            This is your dashboard. You are authenticated and logged in.
                        </div>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>