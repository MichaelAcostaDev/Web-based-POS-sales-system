<div class="row justify-content-center">
    <div class="col-md-5 card shadow-sm p-4">
        <h1 class="h4">Create account</h1>
        <form method="post" action="/register">
            <?= $csrfField ?>
            <input class="form-control mb-2" name="name" placeholder="Name" required>
            <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
            <input class="form-control mb-3" name="password" type="password" minlength="8" placeholder="Password" required>
            <button class="btn btn-primary w-100">Register</button>
        </form>
        <a class="mt-3" href="/login">Back to login</a>
    </div>
</div>
