<div id="confirmation-content">
    <p id="confirmation-message">Confirming your email...</p>
</div>
<?= $csrfField ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.hash.substring(1));
    const accessToken = params.get('access_token');
    const message = document.getElementById('confirmation-message');

    if (!accessToken) {
        message.textContent = 'We could not find a confirmation token. Please request a new confirmation email.';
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
                message.textContent = 'Email confirmed. You can now sign in.';
                const link = document.createElement('a');
                link.href = '/login';
                link.className = 'btn btn-primary btn-block mt-3';
                link.textContent = 'Sign in';
                document.getElementById('confirmation-content').appendChild(link);
            });
        })
        .catch(function (error) {
            message.textContent = error.message;
        });
});
</script>
