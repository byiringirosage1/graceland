<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Not Found') ?> | Graceland Tourism</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=DM+Sans:opsz,wght@9..40,400;9..40,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="min-height:100vh;display:grid;place-items:center;text-align:center;padding:2rem;">
  <div>
    <div style="font-family:var(--font-display);font-size:6rem;color:var(--green-700);line-height:1;">404</div>
    <h1 style="margin:0.5rem 0 1rem;">Page Not Found</h1>
    <p class="text-muted mb-3">The page you're looking for doesn't exist or has moved.</p>
    <a href="<?= url('/') ?>" class="btn btn-primary">Back to Home</a>
  </div>
</body>
</html>
