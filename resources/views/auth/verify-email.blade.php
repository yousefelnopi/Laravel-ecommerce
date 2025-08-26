<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-5" style="max-width: 600px; width: 100%; border-radius: 15px;">
            <h2 class="text-center mb-4 fw-bold">Verify Your Email Address</h2>

            @if(session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-info">
                    {{ session('status') }}
                </div>
            @endif

            <div class="alert alert-info">
                <p class="mb-3">Before proceeding, please check your email for a verification code.</p>
                <p class="mb-0">If you did not receive the email, click the button below to request another one.</p>
            </div>

            <div class="d-flex flex-column gap-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg w-100">Resend Verification Code</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-lg w-100">Logout</button>
                </form>
            </div>

            <!-- Additional help -->
            <div class="mt-4 p-3 bg-light rounded">
                <h6 class="fw-semibold">Need help?</h6>
                <p class="mb-1 small">• Check your spam folder</p>
                <p class="mb-1 small">• Make sure you entered the correct email address</p>
                <p class="mb-0 small">• Contact support if you continue to have issues</p>
            </div>
        </div>
    </div>
</body>
</html>
