<?php
session_start();
require_once 'config/db.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($_POST['password'])) {
        // Evaluate uniqueness across records
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->rowCount() > 0) {
            $message = 'អ៊ីមែលនេះមានអ្នកប្រើប្រាស់រួចរាល់ហើយ!';
            $status = 'danger';
        } else {
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'Normal User')");
            if ($stmt->execute([$name, $email, $hashed_pass])) {
                $message = 'ការបង្កើតគណនីបានជោគជ័យ! សូមចូលទៅកាន់ទំព័រចូលប្រើប្រាស់។';
                $status = 'success';
            }
        }
    } else {
        $message = 'សូមបំពេញព័ត៌មានឱ្យបានគ្រប់ជ្រុងជ្រោយ!';
        $status = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>DeyDospagoda - ចុះឈ្មោះគណនីថ្មី</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1a1a; font-family: 'Kantumruy Pro', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .reg-card { border-top: 5px solid #D4AF37; max-width: 450px; width: 100%; padding: 30px; background: white; border-radius: 12px; }
    </style>
</head>
<body>
<div class="reg-card">
    <h3 class="text-center text-danger fw-bold mb-3">ចុះឈ្មោះគណនីថ្មី</h3>
    
    <?php if(!empty($message)): ?>
        <div class="alert alert-<?php echo $status; ?> py-2"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ឈ្មោះអ្នកប្រើប្រាស់</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">អ៊ីមែល</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">ពាក្យសម្ងាត់</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="register" class="btn btn-danger w-100 mb-2" style="background:#800000;">យល់ព្រមចុះឈ្មោះ</button>
    </form>
    <div class="text-center mt-3">
        <a href="index.php" class="text-decoration-none text-danger">មានគណនីរួចហើយ? ត្រឡប់ទៅចូលប្រើប្រាស់</a>
    </div>
</div>
</body>
</html>