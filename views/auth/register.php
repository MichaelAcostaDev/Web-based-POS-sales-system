<p class="login-box-msg">Register a new account</p>
<form method="post" action="/register">
    <?= $csrfField ?>
    <div class="input-group mb-3">
        <input class="form-control" name="name" placeholder="Full name" autocomplete="name" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
    </div>
    <div class="input-group mb-3">
        <input class="form-control" name="email" type="email" placeholder="Email" autocomplete="email" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
    </div>
    <div class="input-group mb-3">
        <input class="form-control" name="password" type="password" minlength="8" placeholder="Password" autocomplete="new-password" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
    </div>
    <button class="btn btn-primary btn-block">Register</button>
</form>
<p class="mt-3 mb-0"><a href="/login" class="text-center">I already have an account</a></p>
