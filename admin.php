<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/admin_config.php';

if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['admin_csrf'], $token)) {
        $error = 'Session check failed. Refresh and try again.';
    } elseif (isset($_POST['login_password'])) {
        if (hash_equals($adminPassword, (string)$_POST['login_password'])) {
            session_regenerate_id(true);
            $_SESSION['is_portfolio_admin'] = true;
            header('Location: admin.php'); exit;
        }
        $error = 'Incorrect password.';
    } elseif (isset($_POST['logout'])) {
        unset($_SESSION['is_portfolio_admin']);
        header('Location: admin.php'); exit;
    } elseif (!empty($_SESSION['is_portfolio_admin']) && isset($_POST['message_id'], $_POST['status'])) {
        $allowed = ['Pending', 'Accepted', 'Rejected'];
        $status = (string)$_POST['status'];
        $id = filter_var($_POST['message_id'], FILTER_VALIDATE_INT);
        if ($id && in_array($status, $allowed, true)) {
            $stmt = $pdo->prepare('UPDATE collaboration_messages SET status = :status WHERE id = :id');
            $stmt->execute(['status' => $status, 'id' => $id]);
            header('Location: admin.php?updated=1'); exit;
        }
        $error = 'Invalid status update.';
    }
}
$isAdmin = !empty($_SESSION['is_portfolio_admin']);
$messages = [];
if ($isAdmin) {
    $stmt = $pdo->query('SELECT id, name, email, purpose, message, status, created_at FROM collaboration_messages ORDER BY created_at DESC');
    $messages = $stmt->fetchAll();
}
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-main section-wrap admin-main">
  <?php if (!$isAdmin): ?>
    <div class="page-intro"><p class="eyebrow">PRIVATE AREA</p><h1>Admin <em>login.</em></h1><p>This page is for managing collaboration enquiries.</p></div>
    <form class="contact-form admin-login" method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>">
      <label>Admin password<input type="password" name="login_password" required autocomplete="current-password"></label>
      <button class="button button-dark" type="submit">Log in</button>
      <?php if ($error): ?><p class="form-message error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <p class="small-note">Demo password is configured in <code>admin_config.php</code>. Change it before public hosting.</p>
    </form>
  <?php else: ?>
    <div class="admin-heading"><div class="page-intro"><p class="eyebrow">PRIVATE AREA</p><h1>Collaboration <em>inbox.</em></h1><p>View enquiries and update their progress.</p></div>
      <form method="post"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>"><button class="button button-dark" name="logout" value="1">Log out</button></form>
    </div>
    <?php if (isset($_GET['updated'])): ?><p class="admin-notice">Request status updated.</p><?php endif; ?>
    <?php if ($error): ?><p class="form-message error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if (!$messages): ?><div class="admin-empty">No collaboration requests have been received yet.</div><?php else: ?>
      <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Received</th><th>Person</th><th>Enquiry</th><th>Message</th><th>Status</th><th>Update</th></tr></thead><tbody>
      <?php foreach ($messages as $item): ?><tr>
        <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($item['created_at']))) ?></td>
        <td><strong><?= htmlspecialchars($item['name']) ?></strong><br><a href="mailto:<?= htmlspecialchars($item['email']) ?>"><?= htmlspecialchars($item['email']) ?></a></td>
        <td><?= htmlspecialchars($item['purpose']) ?></td><td class="admin-message"><?= nl2br(htmlspecialchars($item['message'])) ?></td>
        <td><span class="status-pill status-<?= strtolower($item['status']) ?>"><?= htmlspecialchars($item['status']) ?></span></td>
        <td><form method="post" class="status-form"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>"><input type="hidden" name="message_id" value="<?= (int)$item['id'] ?>"><select name="status" aria-label="Update status for request <?= (int)$item['id'] ?>"><option <?= $item['status']==='Pending'?'selected':'' ?>>Pending</option><option <?= $item['status']==='Accepted'?'selected':'' ?>>Accepted</option><option <?= $item['status']==='Rejected'?'selected':'' ?>>Rejected</option></select><button class="button button-dark" type="submit">Save</button></form></td>
      </tr><?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
