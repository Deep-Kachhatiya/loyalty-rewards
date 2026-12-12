<?php require 'inc/bootstrap.php'; require 'inc/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = db()->prepare('SELECT * FROM users WHERE email=?'); $s->execute([strtolower(trim($_POST['email'] ?? ''))]); $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true); $_SESSION['uid'] = (int)$u['id'];
        redirect($u['role'] === 'owner' ? 'admin/' : 'dashboard.php');
    }
    flash('err', 'Email or password is wrong.');
}
page_head('Log in', '', null); ?>
<div class="card narrow"><h2 style="margin-top:0">Log in</h2>
<form method="post"><?= csrf_field() ?>
<label for="e">Email</label><input id="e" type="email" name="email" required>
<label for="p">Password</label><input id="p" type="password" name="password" required>
<p><button>Log in</button></p></form></div>
<?php page_foot();
