<?php
session_start();
$user = $_SESSION['admin_user'] ?? 'inconnu';
?>
<div class="module-admin">
	<h2>Admin Module</h2>
	<p>Welcome to the admin module.</p>
	<p>Connecté en tant que: <strong><?php echo htmlspecialchars($user); ?></strong></p>
	<p>
		<a href="/admin/profile">Profil</a> |
		<a href="/admin/change-password">Changer mot de passe</a> |
		<a href="/admin/logout">Se déconnecter</a>
	</p>
</div>
