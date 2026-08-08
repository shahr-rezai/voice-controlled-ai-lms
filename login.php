<?php
require __DIR__ . '/config.php';

$error = '';
$success = isset($_GET['registered']) ? 'Account created successfully. You can log in now.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, name, password_hash, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'professor') {
                header('Location: /lms/professor/dashboard.php');
            } else {
                header('Location: /lms/student/dashboard.php');
            }
            exit;
        } else {
            $error = 'Incorrect email or password.';
        }
    } else {
        $error = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - LearningHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:'Manrope',sans-serif;
            background:linear-gradient(135deg,#CAF0F8,#90E0EF);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
        }
        .login-card{
            width:100%;
            max-width:760px;
            background:#FFFFFF;
            border-radius:22px;
            overflow:hidden;
            display:grid;
            grid-template-columns:300px 1fr;
            box-shadow:0 18px 40px rgba(3,4,94,.12);
        }
        .left-panel{
            background:linear-gradient(135deg,#023E8A,#0096C7);
            color:#FFFFFF;
            padding:40px 32px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .logo{
            width:56px;
            height:56px;
            border-radius:16px;
            background:rgba(255,255,255,.18);
            display:flex;
            align-items:center;
            justify-content:center;
            margin-bottom:20px;
        }
        .logo i{
            font-size:1.5rem;
        }
        .left-panel h1{
            font-size:1.9rem;
            font-weight:800;
            margin-bottom:12px;
        }
        .left-panel p{
            font-size:.95rem;
            line-height:1.6;
            color:rgba(255,255,255,.92);
        }
        .right-panel{
            padding:38px;
            display:flex;
            align-items:center;
        }
        .form-box{
            width:100%;
        }
        .form-box h2{
            color:#03045E;
            font-size:1.8rem;
            font-weight:800;
            margin-bottom:6px;
        }
        .form-box .subtitle{
            color:#64748B;
            margin-bottom:24px;
            font-size:.92rem;
        }
        .alert{
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:18px;
            font-size:.9rem;
        }
        .alert-danger{
            background:#FEE2E2;
            color:#991B1B;
        }
        .alert-success{
            background:#DCFCE7;
            color:#166534;
        }
        .form-group{
            margin-bottom:18px;
        }
        label{
            display:block;
            margin-bottom:8px;
            color:#03045E;
            font-weight:700;
            font-size:.92rem;
        }
        .input-group{
            display:flex;
        }
        .input-group span{
            width:46px;
            background:#F8FCFE;
            border:1px solid #D7EEF5;
            border-right:none;
            border-radius:12px 0 0 12px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#0096C7;
        }
        input{
            width:100%;
            padding:12px 14px;
            border:1px solid #D7EEF5;
            border-left:none;
            border-radius:0 12px 12px 0;
            font-size:.95rem;
            outline:none;
        }
        input:focus{
            border-color:#48CAE4;
        }
        .btn-login{
            width:100%;
            background:#0096C7;
            color:#FFFFFF;
            border:none;
            border-radius:12px;
            padding:13px;
            font-size:1rem;
            font-weight:700;
            cursor:pointer;
            transition:.25s;
            margin-top:8px;
        }
        .btn-login:hover{
            background:#0077B6;
        }
        .register-link{
            margin-top:22px;
            text-align:center;
            color:#64748B;
            font-size:.92rem;
        }
        .register-link a{
            color:#0096C7;
            text-decoration:none;
            font-weight:700;
        }
        @media (max-width:768px){
            .login-card{
                grid-template-columns:1fr;
                max-width:430px;
            }
            .left-panel{
                padding:28px;
                text-align:center;
            }
            .right-panel{
                padding:28px;
            }
            .left-panel h1{
                font-size:1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="left-panel">
            <div class="logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <h1>LearningHub</h1>
            <p>
                Access your courses, assignments, learning materials, announcements, and academic dashboard.
            </p>
        </div>
        <div class="right-panel">
            <div class="form-box">
                <h2>Sign in</h2>
                <p class="subtitle">
                    Enter your account credentials to continue.
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/lms/login.php">
                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <span>
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <span>
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">
                        Sign In
                    </button>
                </form>

                <div class="register-link">
                    Don't have an account? <a href="/lms/register.php">Create one</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>