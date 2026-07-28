<?php
$error = $error ?? null;
$success = $success ?? null;
?>
<div class="admin-change-password">
  <h2>Changer le mot de passe</h2>
  <?php if (!empty($error)): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <div class="success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>
  <form method="post" action="/admin/change-password">
    <label>Mot de passe actuel<br><input type="password" name="current_password" required></label><br>
    <label>Nouveau mot de passe<br><input type="password" name="new_password" required></label><br>
    <label>Confirmer le nouveau mot de passe<br><input type="password" name="confirm_password" required></label><br>
    <button type="submit">Changer</button>
  </form>
</div>
