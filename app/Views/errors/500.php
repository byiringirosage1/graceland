<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Server Error | Graceland Tourism</title>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="min-height:100vh;display:grid;place-items:center;text-align:center;padding:2rem;">
  <div>
    <div style="font-family:var(--font-display);font-size:5rem;color:var(--gold-500);">500</div>
    <h1>Something went wrong</h1>
    <p class="text-muted mb-3">We're working on it. Please try again shortly.</p>
    <a href="<?= url('/') ?>" class="btn btn-primary">Home</a>
  </div>
</body>
</html>
