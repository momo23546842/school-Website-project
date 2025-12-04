<?php
session_start();
if (!isset($_SESSION['admin'])) {
  if (isset($_POST['pass']) && $_POST['pass']==='Admin123') {
    $_SESSION['admin']=true; header('Location: '.$_SERVER['PHP_SELF']); exit;
  }
  echo '<!doctype html><meta charset="utf-8"><title>Admin Login</title>
        <h2>Admin Login</h2>
        <form method="post" style="margin:20px 0">
          <input type="password" name="pass" placeholder="Password">
          <button type="submit">Login</button>
        </form>'; exit;
}

// logout
if (isset($_GET['logout'])) { session_destroy(); header('Location: '.$_SERVER['PHP_SELF']); exit; }

require __DIR__ . '/db.php'; // $mysqli
$res = $mysqli->query('SELECT id, created_at, name, email, role, message, cover_path, resume_path
                       FROM careers_applications ORDER BY created_at DESC');
?>
<!doctype html><meta charset="utf-8"><title>Applications (Admin)</title>
<h2>Applications (Admin)</h2>
<form method="get" style="margin-bottom:10px"><button name="logout" value="1">Logout</button></form>
<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>Date</th><th>Name</th><th>Email</th><th>Role</th><th>Message</th><th>Cover</th><th>Resume</th>
  </tr>
  <?php while($r = $res->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($r['created_at']) ?></td>
    <td><?= htmlspecialchars($r['name']) ?></td>
    <td><?= htmlspecialchars($r['email']) ?></td>
    <td><?= htmlspecialchars($r['role']) ?></td>
    <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
    <td>
      <?php if($r['cover_path']): ?>
        <a href="<?= htmlspecialchars($r['cover_path']) ?>" download>Download</a>
      <?php else: ?>-<?php endif; ?>
    </td>
    <td>
      <?php if($r['resume_path']): ?>
        <a href="<?= htmlspecialchars($r['resume_path']) ?>" download>Download</a>
      <?php else: ?>-<?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php $res->free(); $mysqli->close(); ?>
