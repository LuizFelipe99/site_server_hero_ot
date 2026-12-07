<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

if (user_logged_in() === true) {
	echo render_page_header('fa-ban', 'Acesso negado', 'Você não tem acesso a esta página');
	echo '<p class="page-empty"><a href="/">Voltar para o início</a></p>';
	include 'layout/overall/footer.php';
	exit();
}

echo render_page_header('fa-lock', 'Conta', 'Entre na sua conta para continuar', 'Esta página precisa de login. Use o formulário ao lado ou crie uma conta grátis.');
?>
<p class="page-empty"><a class="button-play" href="register.php"><i class="fa fa-user-plus"></i> Criar conta</a></p>
<?php include 'layout/overall/footer.php'; ?>
