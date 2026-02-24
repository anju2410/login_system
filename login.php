<?php
session_start();
include "db.php";

$errors = [];
$email_value = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $email_value = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        if ($email === '') {
                $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
        }

        if ($password === '') {
                $errors[] = 'Password is required.';
        }

        if (empty($errors)) {
                $stmt = $conn->prepare('SELECT id, password FROM users WHERE email = ?');
                if ($stmt) {
                        $stmt->bind_param('s', $email);
                        $stmt->execute();
                        $stmt->store_result();
                        if ($stmt->num_rows === 1) {
                                $stmt->bind_result($id, $hash);
                                $stmt->fetch();
                                if (password_verify($password, $hash)) {
                                        $_SESSION['auth'] = $email;
                                        header('Location: dashboard.php');
                                        exit();
                                } else {
                                        $errors[] = 'Invalid email or password.';
                                }
                        } else {
                                $errors[] = 'Invalid email or password.';
                        }
                        $stmt->close();
                } else {
                        $errors[] = 'Database error (prepare failed).';
                }
        }
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="card p-4 shadow-sm" style="width:100%; max-width:420px;">
                <h3 class="mb-3 text-center">Login</h3>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email</label>
                        <input type="email" name="email" id="loginEmail" class="form-control" placeholder="name@example.com" value="<?php echo $email_value; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter password">
                    </div>

                    <div class="mb-2">
                        <a href="forgot.php" class="link-primary">Forgot password?</a>
                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" name="login" class="btn btn-primary">Login</button>
                        <a href="register.php" class="btn btn-link ms-2">Register</a>
                    </div>
                </form>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>