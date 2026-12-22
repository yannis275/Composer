<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageData['title'] ?? ENV['APP_NAME'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="/"><?= ENV['APP_NAME'] ?></a>

            <form class="d-flex ms-auto" method="GET">
                <input type="hidden" name="action" value="search">
                <input class="form-control me-2" type="search" minlength="2" name="query" placeholder="Rechercher un film..." value="<?= htmlspecialchars($_GET['query'] ?? '', ENT_QUOTES) ?>">
                <button class="btn btn-outline-light" type="submit">Rechercher</button>
            </form>

        </div>
    </nav>
    <main class="container mt-4">
        <h1><?= $pageData['title'] ?? ENV['APP_NAME'] ?></h1>