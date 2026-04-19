<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>400 Bad Request</title>
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Optional: full viewport height for centering */
        .error-page {
            min-height: 100vh;
            background: #f8f9fc;
        }

        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: #dc3545;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
        }

        .error-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #343a40;
        }

        .error-message {
            font-size: 1rem;
            color: #6c757d;
        }

        .btn-home {
            padding: 0.75rem 2rem;
            font-weight: 500;
            border-radius: 50px;
        }
    </style>
</head>

<body>
    <div class="error-page d-flex align-items-center">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <!-- Error Code -->
                    <div class="error-code">400</div>

                    <!-- Error Title -->
                    <h1 class="error-title mt-3">Bad Request</h1>

                    <!-- Error Message -->
                    <p class="error-message mt-3 mb-4">
                        Sorry, your browser sent a request that this server could not understand.<br>
                        Please check the URL or try again.
                    </p>

                    <!-- Action Buttons -->
                    <div class="mt-4">
                        <a href="{{ url('/') }}" class="btn btn-danger btn-home me-2">
                            <i class="bi bi-house-door"></i> Go Home
                        </a>
                        <button onclick="history.back()" class="btn btn-outline-secondary btn-home">
                            <i class="bi bi-arrow-left"></i> Go Back
                        </button>
                    </div>

                    <!-- Optional: Small hint -->
                    <p class="text-muted mt-5 small">
                        Error: The server could not understand the request due to invalid syntax.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle (optional, for some interactive components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons CDN (for nice icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>

</html>
