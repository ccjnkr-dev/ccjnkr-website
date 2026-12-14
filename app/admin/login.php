<form class="form panel admin-form" method="post" action="<?= e(adminUrl('login')) ?>">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <div class="field wide"><label for="login-email">Email Address</label><input id="login-email" type="email" name="email" autocomplete="username" maxlength="254" required></div>
    <div class="field wide"><label for="login-password">Password</label><input id="login-password" type="password" name="password" autocomplete="current-password" maxlength="72" required></div>
    <div class="wide"><button class="button button-primary" type="submit">Sign In <?php icon('arrow'); ?></button></div>
</form>
