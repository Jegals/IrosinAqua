<?php
// admin_signup.php
require 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $hashed_password, $role);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success shadow-sm'>Admin account created successfully! <a href='admin_login.php' class='fw-bold text-decoration-none'>Log in here</a>.</div>";
    } else {
        if($conn->errno == 1062) {
            $message = "<div class='alert alert-danger shadow-sm'>Error: Username already exists.</div>";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'>Error: " . $conn->error . "</div>";
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IrosinAqua - Admin Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --italian-ocean: #065A66; /* Deep Aqua */
            --seafoam-green: #97C1A9; /* Muted Green */
            --sun-glint: #F5F5F5;     /* Off-white */
            --diving-rock: #726E61;   /* Earthy Grey */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--sun-glint) 0%, #e0e7e9 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .card-header {
            background-color: var(--italian-ocean) !important;
            padding: 25px;
            border: none;
        }

        .btn-aqua {
            background-color: var(--italian-ocean);
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-aqua:hover {
            background-color: var(--seafoam-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 90, 102, 0.2);
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: var(--seafoam-green);
            box-shadow: 0 0 0 0.25 row rgba(151, 193, 169, 0.25);
        }

        .login-link {
            color: var(--italian-ocean);
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .login-link:hover {
            color: var(--seafoam-green);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-header text-white text-center">
                        <h4 class="mb-0">Create Admin Account</h4>
                        <small class="opacity-75">IrosinAqua Management System</small>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?= $message; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">USERNAME</label>
                                <input type="text" name="username" class="form-control" placeholder="e.g. admin_irosin" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">PASSWORD</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">ASSIGNED ROLE</label>
                                <select name="role" class="form-select" required>
                                    <option value="" selected disabled>Select a role...</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Auditor">Auditor</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-aqua w-100 mb-3">Sign Up Account</button>
                        </form>

                        <div class="text-center">
                            <span class="text-muted small">Already have an account?</span><br>
                            <a href="admin_login.php" class="login-link small">Log in to Management Portal</a>
                        </div>
                    </div>
                </div>
                <p class="text-center mt-4 text-muted small">&copy; 2026 IrosinAqua Hot Springs Resort</p>
            </div>
        </div>
    </div>
</body>
</html>