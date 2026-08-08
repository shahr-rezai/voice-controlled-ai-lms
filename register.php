<?php
require __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $stmt2->bind_param('ssss', $name, $email, $password_hash, $role);

            if ($stmt2->execute()) {
                header('Location: /lms/login.php?registered=1');
                exit;
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account - LearningHub</title>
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
        input, select{
            width:100%;
            padding:12px 14px;
            border:1px solid #D7EEF5;
            border-left:none;
            border-radius:0 12px 12px 0;
            font-size:.95rem;
            outline:none;
            background: #FFFFFF;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        input:focus, select:focus{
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
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h1>Join LearningHub</h1>
            <p>
                Create your account to access courses, assignments, learning materials, announcements, and your academic dashboard.
            </p>
        </div>
        <div class="right-panel">
            <div class="form-box">
                <h2>Create account</h2>
                <p class="subtitle">
                    Fill in your information to create your account.
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/lms/register.php">
                    <div class="form-group">
                        <label>Full name</label>
                        <div class="input-group">
                            <span>
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <input type="text" name="name" placeholder="Enter your full name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                    </div>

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
                            <input type="password" name="password" placeholder="Create a password" required minlength="6">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <div class="input-group">
                            <span>
                                <i class="bi bi-person-badge-fill"></i>
                            </span>
                            <select name="role" required>
                                <option value="student">Student</option>
                                <option value="professor">Professor</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Create Account
                    </button>
                </form>

                <div class="register-link">
                    Already have an account? <a href="/lms/login.php">Sign in</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>