<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Sign in</h1>
                <form method="post" action="/login">
                    <?= $csrfField ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" required>
                    </div>
                    <button class="btn btn-primary w-100">Sign in</button>
                </form>
                <div class="mt-3 d-flex justify-content-between">
                    <a href="/register">Create account</a>
                    <a href="/recover">Forgot password</a>
                </div>
                <a class="btn btn-outline-secondary w-100 mt-3" href="/demo">Open public demo</a>
            </div>
        </div>
    </div>
</div>
