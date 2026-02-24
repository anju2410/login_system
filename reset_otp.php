<?php
session_start();
include "db.php";
include "mail_config.php";

$errors = [];
$success = '';
$email_value = htmlspecialchars($_GET['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Ensure password_otps table exists
$createSql = "CREATE TABLE IF NOT EXISTS password_otps (email VARCHAR(255) PRIMARY KEY, otp_hash VARCHAR(128) NOT NULL, expires_at INT NOT NULL, attempts INT NOT NULL DEFAULT 0)";
$conn->query($createSql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $otp = trim($_POST['otp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validation
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($otp === '') {
        $errors[] = 'Enter the OTP sent to your email.';
    }
    if ($password === '') {
        $errors[] = 'Enter a new password.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Password and confirm password do not match.';
    }

    if (empty($errors)) {
        // Check if OTP exists and is valid
        $selectStmt = $conn->prepare('SELECT otp_hash, expires_at FROM password_otps WHERE email = ?');
        
        if (!$selectStmt) {
            $errors[] = 'Database error: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
        } else {
            $selectStmt->bind_param('s', $email);
            if (!$selectStmt->execute()) {
                $errors[] = 'Database error: ' . htmlspecialchars($selectStmt->error, ENT_QUOTES, 'UTF-8');
            } else {
                $selectStmt->bind_result($storedOtpHash, $expiresAt);
                
                if ($selectStmt->fetch()) {
                    // Free the result set before running the next query
                    $selectStmt->free_result();
                    
                    // OTP record found
                    if (time() > $expiresAt) {
                        $errors[] = 'OTP has expired. Request a new one.';
                    } else {
                        // Verify OTP hash
                        $otpHash = hash('sha256', $otp);
                        if (!hash_equals($storedOtpHash, $otpHash)) {
                            $errors[] = 'Invalid OTP.';
                        } else {
                            // OTP is valid, update password
                            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);
                            
                            $updateStmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
                            if (!$updateStmt) {
                                $errors[] = 'Database error: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
                            } else {
                                $updateStmt->bind_param('ss', $newPasswordHash, $email);
                                if (!$updateStmt->execute()) {
                                    $errors[] = 'Database error: ' . htmlspecialchars($updateStmt->error, ENT_QUOTES, 'UTF-8');
                                } else {
                                    // Delete OTP record (single-use)
                                    $deleteStmt = $conn->prepare('DELETE FROM password_otps WHERE email = ?');
                                    if ($deleteStmt) {
                                        $deleteStmt->bind_param('s', $email);
                                        $deleteStmt->execute();
                                        $deleteStmt->close();
                                    }
                                    
                                    $success = 'Password reset successful. You can now <a href="login.php" class="alert-link">login</a>.';
                                    $email_value = '';
                                }
                                $updateStmt->close();
                            }
                        }
                    }
                } else {
                    // No OTP record found for this email
                    $errors[] = 'No OTP request found for that email.';
                }
            }
            $selectStmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password (OTP)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  </head>
  <body>
    <div class="d-flex align-items-center justify-content-center min-vh-100">
      <div class="card p-4 shadow-sm" style="width:100%; max-width:480px;">
        <h3 class="mb-3 text-center">Reset Password</h3>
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

        <form method="post" action="reset_otp.php">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="<?php echo $email_value; ?>">
          </div>
          <div class="mb-3">
            <label for="otp" class="form-label">OTP</label>
            <input type="text" name="otp" id="otp" class="form-control" placeholder="Enter the 6-digit code">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input type="password" name="password" id="password" class="form-control">
          </div>
          <div class="mb-3">
            <label for="confirm" class="form-label">Confirm Password</label>
            <input type="password" name="confirm" id="confirm" class="form-control">
          </div>
          <div class="mt-3 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Reset Password</button>
            <a href="login.php" class="btn btn-secondary ms-2">Back</a>
          </div>
        </form>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>

