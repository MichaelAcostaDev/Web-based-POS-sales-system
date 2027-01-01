<p class="login-box-msg">Enter your email to receive password recovery instructions</p>
<form method="post" action="/recover">
    <?= $csrfField ?>
    <div class="input-group mb-3">
        <input class="form-control" name="email" type="email" placeholder="Email" autocomplete="email" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
    </div>
    <button class="btn btn-primary btn-block">Send recovery email</button>
</form>
<p class="mt-3 mb-0"><a href="/login">Back to sign in</a></p>
