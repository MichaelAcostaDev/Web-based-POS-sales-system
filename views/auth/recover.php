<div class="row justify-content-center">
    <div class="col-md-5 card shadow-sm p-4">
        <h1 class="h4">Password recovery</h1>
        <form method="post" action="/recover">
            <?= $csrfField ?>
            <input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
            <button class="btn btn-primary w-100">Send recovery email</button>
        </form>
        <a class="mt-3" href="/login">Back to login</a>
    </div>
</div>
