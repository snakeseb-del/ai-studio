<?php
$error = $error ?? null;
?>
<div class="admin-login">
  <h2>Admin Login</h2>
  <?php if (!empty($error)): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <form method="post" action="/admin/login">
    <label>Utilisateur<br><input type="text" name="username" required></label><br>
    <label>Mot de passe<br><input type="password" name="password" required></label><br>
    <button type="submit">Se connecter</button>
  </form>
</div>
