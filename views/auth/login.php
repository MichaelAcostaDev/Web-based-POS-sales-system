<p class="login-box-msg">Sign in to start your session</p>
<form method="post" action="/login">
    <?= $csrfField ?>
    <div class="input-group mb-3">
        <input class="form-control" id="email" name="email" type="email" placeholder="Email" autocomplete="username" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
    </div>
    <div class="input-group mb-3">
        <input class="form-control" id="password" name="password" type="password" placeholder="Password" autocomplete="current-password" required>
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
    </div>
    <div class="row">
        <div class="col-12"><button class="btn btn-primary btn-block" type="submit">Sign in</button></div>
    </div>
</form>
<div class="social-auth-links text-center mb-3">
    <a class="btn btn-block btn-outline-primary" href="/demo"><i class="fas fa-eye mr-2"></i>Open public demo</a>
</div>
<p class="mb-1"><a href="/recover">I forgot my password</a></p>
<p class="mb-0"><a href="/register" class="text-center">Create an account</a></p>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.hash.substring(1));
    const accessToken = params.get('access_token');
    const type = params.get('type');
    if (!accessToken || type !== 'signup') {
        return;
    }

    const csrf = document.querySelector('input[name="_csrf"]');
    const body = new URLSearchParams({
        access_token: accessToken,
        _csrf: csrf ? csrf.value : ''
    });

    fetch('/auth/callback', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: body.toString()
    })
        .then(function (response) {
            return response.json().then(function (payload) {
                if (!response.ok) {
                    throw new Error(payload.error || 'Email confirmation failed.');
                }
                window.location.replace(payload.redirect || '/dashboard');
            });
        })
        .catch(function (error) {
            console.error(error.message);
        });
});
</script>
