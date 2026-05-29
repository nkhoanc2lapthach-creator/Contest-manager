<?php
session_start();

// Nếu đã đăng nhập rồi thì tự động chuyển hướng đúng quyền
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: candidate/dashboard.php");
    }
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    
    $file_path = "data/users.csv";
    if (file_exists($file_path)) {
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            // Bỏ qua dòng tiêu đề của CSV
            fgetcsv($handle); 
            
            $login_success = false;
            while (($data = fgetcsv($handle)) !== FALSE) {
                // data[0]: username, data[1]: password (md5), data[2]: fullname, data[3]: role
                if ($data[0] === $user && $data[1] === md5($pass)) {
                    $_SESSION['username'] = $data[0];
                    $_SESSION['fullname'] = $data[2];
                    $_SESSION['role'] = $data[3];
                    $login_success = true;
                    break;
                }
            }
            fclose($handle);
            
            if ($login_success) {
                if ($_SESSION['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: candidate/dashboard.php");
                }
                exit();
            } else {
                $error = "Tài khoản hoặc mật khẩu không chính xác!";
            }
        }
    } else {
        $error = "Hệ thống cơ sở dữ liệu lỗi (Thiếu file users.csv)!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Hệ thống Code Contest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #0f172a; /* Slate 900 */
            color: #e2e8f0;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #1e293b; /* Slate 800 */
            border: 1px solid #334155;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.15); /* Neon Cyan Glow */
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
        }
        .brand-icon {
            font-family: 'Fira Code', monospace;
            color: #06b6d4; /* Neon Cyan */
            font-size: 3rem;
            text-align: center;
            margin-bottom: 1rem;
        }
        .form-control {
            background-color: #0f172a;
            border: 1px solid #475569;
            color: #f8fafc;
        }
        .form-control:focus {
            background-color: #0f172a;
            border-color: #06b6d4;
            box-shadow: 0 0 0 0.25rem rgba(6, 182, 212, 0.25);
            color: #f8fafc;
        }
        .btn-cyan {
            background-color: #06b6d4;
            color: #0f172a;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-cyan:hover {
            background-color: #22d3ee;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.4);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-icon">
        <i class="bi bi-terminal-box"></i>
        <div style="font-size: 1.25rem; font-weight: 600; margin-top: 0.5rem; letter-spacing: 1px;">CODE_CONTEST v1.0</div>
    </div>
    
    <h5 class="text-center text-muted mb-4" style="font-size: 0.9rem;">HỆ THỐNG QUẢN LÝ & CHẤM BÀI TỰ ĐỘNG</h5>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger d-flex align-items-center style-error" role="alert" style="background-color: #7f1d1d; border-color: #991b1b; color: #fca5a5; font-size: 0.85rem;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div><?= $error ?></div>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label text-secondary" style="font-size: 0.85rem;">Tên đăng nhập</label>
            <div class="input-group">
                <span class="input-group-text" style="background-color: #0f172a; border-color: #475569; color: #94a3b8;"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Nhập username..." required autocomplete="off">
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label text-secondary" style="font-size: 0.85rem;">Mật khẩu</label>
            <div class="input-group">
                <span class="input-group-text" style="background-color: #0f172a; border-color: #475569; color: #94a3b8;"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
            </div>
        </div>

        <button type="submit" class="btn btn-cyan w-100 py-2.5 rounded-3"><i class="bi bi-box-arrow-in-right me-2"></i> ĐĂNG NHẬP HỆ THỐNG</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>