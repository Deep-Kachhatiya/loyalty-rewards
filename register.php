<?php require 'inc/bootstrap.php'; require 'inc/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8) {
        flash('err', 'Enter your name, a valid email and a password of at least 8 characters.');
    } else {
        $x = db()->prepare('SELECT id FROM users WHERE email=?'); $x->execute([$email]);
        if ($x->fetch()) flash('err', 'That email already has an account. Log in instead.');
        else {
            db()->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)')->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
            session_regenerate_id(true); $_SESSION['uid'] = (int)db()->lastInsertId();
            flash('ok', 'Welcome aboard. Enter the code from your first box.'); redirect('dashboard.php');
        }
    }
}
page_head('Join', '', null); ?>
<div class="card narrow"><h2 style="margin-top:0">Create your account</h2>
<form method="post"><?= csrf_field() ?>
<label for="n">Name</label><input id="n" name="name" required value="<?= h($_POST['name'] ?? '') ?>">
<label for="e">Email</label><input id="e" type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
<label for="p">Password (8+ characters)</label><input id="p" type="password" name="password" minlength="8" required>
<p><button>Create account</button></p></form></div>
<?php page_foot();
