<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

// ... rest of your register code

// ... rest of your register.php code
/**
 * Register Page
 */

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?page=dashboard');
    exit();
}

$page_title = 'Register';
$register_error = '';
$register_success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $full_name = trim($_POST['full_name']);

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $register_error = 'Please fill in all fields';
    } elseif (strlen($password) < 6) {
        $register_error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $register_error = 'Passwords do not match';
    } else {
        // Check if username/email exists
        $check = getOneResult("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);

        if ($check) {
            $register_error = 'Username or email already exists';
        } else {
            // Register user
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $insert = "INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)";
            
            if (runQuery($insert, [$username, $email, $hashed_password, $full_name, 'customer'])) {
                $register_success = 'Registration successful! You can now login.';
            } else {
                $register_error = 'Registration failed. Please try again.';
            }
        }
    }
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg" data-aos="fade-up">
                <div class="card-header text-white text-center py-4">
                    <h2 class="mb-0"><i class="fas fa-user-plus"></i> Register</h2>
                </div>
                <div class="card-body p-5">
                    <?php if ($register_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $register_error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($register_success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?php echo $register_success; ?>
                            <br><a href="<?php echo BASE_URL; ?>/index.php?page=login">Go to Login</a>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   placeholder="Enter your full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="Choose a username" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Enter password (min 6 characters)" required>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirm your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-user-plus"></i> Register
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0">
                        Already have an account? <a href="<?php echo BASE_URL; ?>/index.php?page=login" class="fw-bold text-decoration-none">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
