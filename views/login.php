<?php
echo '<form method="POST" action="index.php?action=login">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Senha" required>
    <button>Login</button>
</form>

<a href="index.php?action=registerView">Criar conta</a>';

?>