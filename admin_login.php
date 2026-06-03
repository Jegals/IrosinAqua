<?php
session_start();
require 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if keys exist to avoid warnings
    $user = isset($_POST['username']) ? $_POST['username'] : '';
    $pass = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // Verify: Use 'password_hash' based on your signup code
    if ($admin && password_verify($pass, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'];

        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "<div class='alert alert-danger'>Invalid username or password.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IrosinAqua - Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --italian-ocean: #065A66;
            --seafoam-green: #97C1A9;
        }
        body { background-color: #f8f9fa; }
        .card-header { background-color: var(--italian-ocean) !important; }
        .btn-aqua { 
            background-color: var(--italian-ocean); 
            color: white; 
            transition: 0.3s;
        }
        .btn-aqua:hover { 
            background-color: var(--seafoam-green); 
            color: white; 
        }
        .aqua-link { color: var(--italian-ocean); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 mt-5" style="border-radius: 15px;">
                    <div class="card-header text-white text-center py-3" style="border-radius: 15px 15px 0 0;">
                        <h4 class="mb-0">IrosinAqua Management</h4>
                    </div>
                    <div class="card-body p-4">
                        <?= $error; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-aqua w-100 py-2">Log In</button>
                        </form>
                        <div class="mt-4 text-center">
                            <small>New here? <a href="admin_signup.php" class="aqua-link">Create an account</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>