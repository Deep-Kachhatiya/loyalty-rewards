<?php require 'inc/bootstrap.php'; require 'inc/layout.php'; require 'inc/service.php';
$user = require_login('customer');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['code'])) [$ok, $msg] = redeem_code($user, $_POST['code']);
    else [$ok, $msg] = claim_reward($user, (int)($_POST['reward_id'] ?? 0));
    flash($ok ? 'ok' : 'err', $msg); redirect('dashboard.php');
}
$rewards = db()->query('SELECT * FROM rewards WHERE active=1 ORDER BY cost')->fetchAll();
$h = db()->prepare("SELECT p.name, p.points, c.redeemed_at, c.code_hint FROM codes c JOIN products p ON p.id=c.product_id WHERE c.redeemed_by=? ORDER BY c.redeemed_at DESC LIMIT 20");
$h->execute([$user['id']]); $hist = $h->fetchAll();
$c = db()->prepare('SELECT r.title, c.cost, c.status, c.created_at FROM claims c JOIN rewards r ON r.id=c.reward_id WHERE c.user_id=? ORDER BY c.id DESC LIMIT 20');
$c->execute([$user['id']]); $claims = $c->fetchAll();
page_head('My box', '', $user); ?>
<div class="seal"><b><?= (int)$user['points'] ?></b><small>points</small></div>
<h1>Hi, <?= h(explode(' ', $user['name'])[0]) ?>.</h1>
<form method="post" class="label"><?= csrf_field() ?>
<p><label for="code" style="margin:0">Code from inside the box flap</label></p>
<input id="code" name="code" placeholder="XXXX-XXXX-XXXX" maxlength="14" autocomplete="off" required>
<button>Redeem code</button></form>
<h2>Rewards</h2>
<div class="rewards"><?php foreach ($rewards as $r): $can = $user['points'] >= $r['cost'] && $r['stock'] > 0; ?>
<div class="card"><div class="cost"><?= (int)$r['cost'] ?> pts</div><strong><?= h($r['title']) ?></strong>
<p><?= $r['stock'] > 0 ? (int)$r['stock'] . ' left' : '<span class="tag bad">Out of stock</span>' ?></p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="reward_id" value="<?= (int)$r['id'] ?>">
<button <?= $can ? '' : 'disabled class="alt"' ?>><?= $can ? 'Claim reward' : 'Need more points' ?></button></form></div>
<?php endforeach; if (!$rewards) echo '<p>No rewards yet. Check back soon.</p>'; ?></div>
<h2>Boxes you have redeemed</h2>
<div class="scroll"><table><tr><th>Product</th><th>Points</th><th>Code ends</th><th>When</th></tr>
<?php foreach ($hist as $x): ?><tr><td><?= h($x['name']) ?></td><td>+<?= (int)$x['points'] ?></td><td class="code"><?= h($x['code_hint']) ?></td><td><?= h($x['redeemed_at']) ?></td></tr>
<?php endforeach; if (!$hist) echo '<tr><td colspan="4">Nothing yet. Enter your first code above.</td></tr>'; ?></table></div>
<h2>Your reward claims</h2>
<div class="scroll"><table><tr><th>Reward</th><th>Points</th><th>Status</th><th>When</th></tr>
<?php foreach ($claims as $x): ?><tr><td><?= h($x['title']) ?></td><td>-<?= (int)$x['cost'] ?></td><td><span class="tag <?= h($x['status']) ?>"><?= h($x['status']) ?></span></td><td><?= h($x['created_at']) ?></td></tr>
<?php endforeach; if (!$claims) echo '<tr><td colspan="4">No claims yet.</td></tr>'; ?></table></div>
<?php page_foot();
