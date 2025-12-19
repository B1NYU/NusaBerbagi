<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NusaBerbagi</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-logo {
            width: 80px;
            margin-bottom: 20px;
        }
        .divider {
            margin: 25px 0;
            border-top: 1px solid #eee;
            position: relative;
        }
        .divider span {
            background: white;
            padding: 0 10px;
            color: #888;
            font-size: 0.8rem;
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        .btn-guest {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            background-color: #e3f2fd;
            color: #0095ff;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-guest:hover { background-color: #bbdefb; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 style="color: #0095ff; margin-bottom: 5px;">NusaBerbagi</h2>
        <p style="color: #666; font-size: 0.9rem; margin-bottom: 30px;">Platform Donasi Terpercaya</p>

        <?php if(isset($_GET['pesan'])): ?>
            <div style="background: #ffebee; color: #d32f2f; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                <?= htmlspecialchars($_GET['pesan']) ?>
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group" style="text-align: left;">
                <label class="form-label">Username Admin</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>
            <div class="form-group" style="text-align: left;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" name="login_admin" class="btn-submit">Masuk sebagai Admin</button>
        </form>

        <div class="divider"><span>ATAU</span></div>

        <form action="proses_login.php" method="POST">
            <button type="submit" name="login_user" class="btn-guest">
                <i class="fa-solid fa-user"></i> Masuk sebagai Donatur
            </button>
        </form>
    </div>

</body>
</html>