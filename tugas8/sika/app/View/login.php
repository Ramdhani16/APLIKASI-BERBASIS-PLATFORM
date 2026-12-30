<form method="post" class="card"><h1>Sistem Informasi Akademik</h1><p>Masuk dengan akun SIKA Anda.</p>
<?php if ($error): ?><p class="err" role="alert"><?= e($error) ?></p><?php endif ?>
<?= Csrf::field() ?>
<label>Username <input name="username" required autocomplete="username"></label>
<label>Password <input type="password" name="password" required autocomplete="current-password"></label>
<button>Masuk</button></form>
