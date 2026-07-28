<?php
$user = $user ?? null;
?>
<div class="admin-profile">
  <h2>Profil</h2>
  <?php if (!$user): ?>
    <p>Utilisateur introuvable.</p>
  <?php else: ?>
    <ul>
      <li><strong>Username:</strong> <?php echo htmlspecialchars($user['username'] ?? ''); ?></li>
      <li><strong>Nom:</strong> <?php echo htmlspecialchars($user['name'] ?? ''); ?></li>
      <li><strong>Rôle:</strong> <?php echo htmlspecialchars($user['role'] ?? ''); ?></li>
    </ul>
    <p><a href="/admin/change-password">Changer mot de passe</a> | <a href="/admin/logout">Se déconnecter</a></p>
  <?php endif; ?>
</div>
