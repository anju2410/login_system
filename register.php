<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    session_start();
    include "db.php";

    $errors = [];
    $success = '';
    $email_value = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        $email_value = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        if ($email === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        if ($password === '') {
            $errors[] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Password and confirm password do not match.';
        }

        if (empty($errors)) {
            // check if email already exists
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
            if ($stmt) {
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) {
                    $errors[] = 'An account with this email already exists.';
                }
                $stmt->close();
            } else {
                $errors[] = 'Database error (prepare failed).';
            }
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
            if ($stmt) {
                $stmt->bind_param('ss', $email, $hash);
                if ($stmt->execute()) {
                    $success = 'Registration successful. You can now <a href="login.php" class="alert-link">login</a>.';
                    // clear email value on success
                    $email_value = '';
                } else {
                    $errors[] = 'Database error (insert failed).';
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
        <title>Register</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
      </head>
      <body>
        <div class="d-flex align-items-center justify-content-center min-vh-100">
          <div class="card p-4 shadow-sm" style="width:100%; max-width:420px;">
            <h3 class="mb-3 text-center">Registration Form</h3>
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                  <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php elseif ($success): ?>
              <div class="alert alert-success" role="alert">
                <?php echo $success; ?>
              </div>
            <?php endif; ?>

            <form method="post" action="register.php">
              <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" value="<?php echo $email_value; ?>">
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" aria-describedby="passwordHelp" />
                <div id="passwordHelp" class="form-text">Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.</div>
              </div>

              <div class="mb-3">
                <label for="confirmpassword" class="form-label">Confirm Password</label>
                <input type="password" name="confirm" id="confirmpassword" class="form-control" aria-describedby="confirmHelp" />
                <div id="confirmHelp" class="form-text">Repeat your password.</div>
              </div>

              <div class="mt-3 d-flex justify-content-end">
                <button type="submit" name="register" class="btn btn-primary">Register</button>
                <button type="button" class="btn btn-secondary ms-2" onclick="window.location.href='login.php'">Cancel</button>
              </div>
            </form>
          </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
      </body>
    </html>