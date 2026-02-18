<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h5 class="mb-0">Verify OTP</h5>
                </div>

                <div class="card-body p-4">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verify.otp') }}">
                        @csrf

                        <!-- OTP Input -->
                        <div class="mb-3">
                            <label class="form-label">Enter OTP</label>
                            <input type="text"
                                   name="otp"
                                   class="form-control text-center @error('otp') is-invalid @enderror"
                                   placeholder="Enter 6 digit OTP"
                                   maxlength="6"
                                   required>

                            @error('otp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Verify Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Verify OTP
                            </button>
                        </div>
                    </form>

                </div>

                <div class="card-footer text-center text-muted small">
                    Didn’t receive OTP? <a href="#">Resend</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
