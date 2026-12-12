<?php require 'inc/bootstrap.php'; require 'inc/layout.php';
$u = current_user();
if ($u) redirect($u['role'] === 'owner' ? 'admin/' : 'dashboard.php');
page_head('Home', '', null); ?>
<h1>Every box has a code inside.</h1>
<p class="lede">Open the box, find the code printed on the flap, type it in. Each code works once and turns into points you can swap for rewards.</p>
<a class="btn" href="register.php">Create your account</a> <a class="btn alt" href="login.php">I already have one</a>
<div class="steps">
<div class="card"><h2>Buy a box</h2><p>Look for the code label inside the flap.</p></div>
<div class="card"><h2>Enter the code</h2><p>Codes are checked once and locked to your account.</p></div>
<div class="card"><h2>Pick a reward</h2><p>Spend points on boxes, bags and discounts.</p></div>
</div>
<?php page_foot();
