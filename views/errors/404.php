<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page non trouvée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="display-1 text-muted">404</h1>
        <p class="lead">Page non trouvée</p>
        <a href="<?= function_exists('baseUrl') ? baseUrl() : '/' ?>" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</body>
</html>
