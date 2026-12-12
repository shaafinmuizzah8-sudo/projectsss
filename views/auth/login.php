<?php

declare(strict_types=1);

// File location: views/auth/login.php
require_once dirname(__DIR__, 2) . '/config.php';

$error = '';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../../app.php?page=dashboard');
    exit;
}

if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!hash_equals($_SESSION['login_csrf'], $token)) {
        $error = 'Your session expired. Refresh the page and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter your email address and password.';
    } else {
        try {
            $stmt = db()->prepare(
                'SELECT id, email, password, role FROM users WHERE email = :email LIMIT 1'
            );
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                unset($_SESSION['login_csrf']);

                header('Location: ../../app.php?page=dashboard');
                exit;
            }

            $error = 'Incorrect email address or password.';
        } catch (PDOException $exception) {
            $error = 'Unable to sign in. Please check the database connection.';
        }
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Island Xpress</title>
    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f1f5f9;
            color: #172033;
            font-family: Arial, sans-serif
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 12px 35px #0f172a14
        }

        h1 {
            margin: 0;
            font-size: 28px
        }

        .sub {
            margin: 8px 0 26px;
            color: #64748b;
            line-height: 1.5
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-size: 14px;
            font-weight: bold
        }

        input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 15px
        }

        .password-row {
            display: flex;
            gap: 8px
        }

        .password-row input {
            flex: 1;
            min-width: 0
        }

        .toggle {
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #f8fafc;
            cursor: pointer
        }

        .submit {
            width: 100%;
            margin-top: 24px;
            padding: 13px;
            border: 0;
            border-radius: 9px;
            background: #1d4ed8;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer
        }

        .error {
            margin-bottom: 16px;
            padding: 12px;
            border-radius: 9px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px
        }

        .footer {
            margin-top: 20px;
            color: #94a3b8;
            font-size: 12px;
            text-align: center
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>Island Xpress</h1>
        <p class="sub">Sign in to your courier management account.</p>
        <?php if ($error !== ''): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['login_csrf']) ?>">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="username"
                value="<?= h((string) ($_POST['email'] ?? '')) ?>" placeholder="Enter your email" required>
            <label for="password">Password</label>
            <div class="password-row">
                <input id="password" name="password" type="password" autocomplete="current-password"
                    placeholder="Enter your password" required>
                <button class="toggle" type="button" id="togglePassword">Show</button>
            </div>
            <button class="submit" type="submit">Login</button>
        </form>
        <p class="footer">Authorized Island Xpress users only</p>
    </main>
    <script>
        const input = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        toggle.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.textContent = show ? 'Hide' : 'Show';
        });
    </script>
</body>

</html>