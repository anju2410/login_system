<?php
session_start();
include "db.php";
include "mail_config.php";

$errors = [];
$success = '';
$email_value = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$email = trim($_POST['email'] ?? '');
		$email_value = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

		if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$errors[] = 'Enter a valid email address.';
		} else {
				$stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
				if ($stmt) {
						$stmt->bind_param('s', $email);
						$stmt->execute();
						$stmt->store_result();
						$user_exists = $stmt->num_rows > 0;
						$stmt->close();
				} else {
						$errors[] = 'Database error (prepare failed).';
						$user_exists = false;
				}
		}

		if (empty($errors)) {
				// Create OTP table if not exists
				$createSql = "CREATE TABLE IF NOT EXISTS password_otps (email VARCHAR(255) PRIMARY KEY, otp_hash VARCHAR(128) NOT NULL, expires_at INT NOT NULL, attempts INT NOT NULL DEFAULT 0)";
				$conn->query($createSql);

				// Generate OTP only if account exists. Otherwise respond with generic message.
				if ($user_exists) {
						try {
								$otp = random_int(100000, 999999);
						} catch (Exception $e) {
								$errors[] = 'Could not generate OTP.';
						}
				}
		}

		if (empty($errors)) {
				if ($user_exists) {
						$otp_hash = hash('sha256', (string)$otp);
						$expires = time() + 600; // 10 minutes
						$stmt = $conn->prepare('REPLACE INTO password_otps (email, otp_hash, expires_at, attempts) VALUES (?, ?, ?, 0)');
						if ($stmt) {
								$stmt->bind_param('ssi', $email, $otp_hash, $expires);
								if ($stmt->execute()) {
										// Send OTP via Gmail SMTP
										$subject = 'Your password reset OTP';
										$body = "Hello,\n\nYour OTP code is: <strong>$otp</strong>\n\nThis code is valid for 10 minutes.\n\nIf you did not request this, please ignore this email.";
										
										$mailResult = sendEmailViaGmail($email, $subject, $body, true);
										
										if ($mailResult['success']) {
											$success = '<strong>OTP sent successfully!</strong><br>';
											$success .= 'Check your email for the OTP code.';
											$success .= '<br><br><a href="reset_otp.php?email=' . urlencode($email) . '" class="btn btn-success btn-sm">Continue to Reset Password</a>';
										} else {
											$errors[] = 'Failed to send OTP email: ' . htmlspecialchars($mailResult['error'], ENT_QUOTES, 'UTF-8');
										}
								} else {
										$errors[] = 'Database error (insert failed).';
								}
								$stmt->close();
						} else {
								$errors[] = 'Database error (prepare failed).';
						}
				} else {
						// Generic message (do not reveal whether account exists)
						$success = 'If an account exists for that email, an OTP was sent. Check your email.';
				}
		}
}
?>

<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Forgot Password (OTP)</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
	</head>
	<body>
		<div class="d-flex align-items-center justify-content-center min-vh-100">
			<div class="card p-4 shadow-sm" style="width:100%; max-width:420px;">
				<h3 class="mb-3 text-center">Forgot Password</h3>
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

				<form method="post" action="forgot.php">
					<div class="mb-3">
						<label for="email" class="form-label">Email address</label>
						<input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="<?php echo $email_value; ?>">
					</div>
					<div class="mt-3 d-flex justify-content-end">
						<button type="submit" class="btn btn-primary">Send OTP</button>
						<a href="login.php" class="btn btn-secondary ms-2">Back</a>
					</div>
				</form>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
	</body>
</html>

