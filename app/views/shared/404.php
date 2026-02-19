<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center">
        <i class="bi bi-exclamation-triangle text-warning" style="font-size:5rem;"></i>
        <h1 class="display-4 fw-bold mt-3">404</h1>
        <p class="lead text-muted">Oops! The page you're looking for doesn't exist.</p>
        <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>" class="btn btn-primary">
            <i class="bi bi-house me-2"></i>Go Home
        </a>
    </div>
</body>
</html>
