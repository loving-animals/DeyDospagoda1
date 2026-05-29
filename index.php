<?php
session_start();
require_once 'config/db.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['assigned_page'] = $user['assigned_page'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវឡើយ!';
        }
    } else {
        $error = 'សូមបំពេញព័ត៌មានគ្រប់ប្រឡោះ!';
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>DeyDospagoda - ចូលប្រើប្រាស់ប្រព័ន្ធ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        body { background: #1a1a1a; font-family: 'Kantumruy Pro', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { border-top: 5px solid #D4AF37; max-width: 420px; width: 100%; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="text-danger fw-bold">ប្រព័ន្ធគ្រប់គ្រងវត្តដីដុះ</h3>
        <p class="text-muted">សូមបំពេញព័ត៌មានដើម្បីចូលប្រើប្រាស់</p>
    </div>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger py-2"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">អ៊ីមែល (Email)</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">ពាក្យសម្ងាត់ (Password)</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-danger w-100 mb-3" style="background:#800000;">ចូលប្រើប្រាស់</button>
    </form>

    <div class="text-center my-2 text-muted">ឬចូលតាមរយៈ</div>
    <div id="g_id_onload"
         data-client_id="YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com"
         data-context="signin"
         data-ux_mode="popup"
         data-callback="handleCredentialResponse"
         data-auto_prompt="false">
    </div>
    <div class="g_id_signin d-flex justify-content-center" data-type="standard" data-shape="pill" data-theme="outline" data-text="signin_with" data-size="large" data-logo_alignment="left"></div>

    <div class="text-center mt-3">
        <a href="register.php" class="text-decoration-none text-danger">មិនទាន់មានគណនី? ចុះឈ្មោះនៅទីនេះ</a>
    </div>
</div>

<script>
function handleCredentialResponse(response) {
    // This callback executes upon successful Google authentication token returns.
    // In production, forward response.credential via fetch POST to an endpoint processing OAuth validation verified tokens.
    console.log("Encoded JWT ID token: " + response.credential);
    alert("ការតភ្ជាប់ Google API ទទួលបានជោគជ័យ! (សូមកំណត់ Client ID ពិតប្រាកដក្នុងកូដរបស់អ្នក)");
}
</script>
</body>
</html>