<?php
define('ROOT', dirname(__DIR__));
require_once ROOT . '/vendor/autoload.php';

define("ENV", parse_ini_file(ROOT."/.env"));

require_once ROOT . '/includes/actions.php';

$pageData = match ($_GET['action'] ?? 'trending') {
    'detail' => getAndDisplayMovieDetail($_GET['id']),
    'search' => getAndDisplaySearchResults($_GET['query'] ?? '', $_GET['page'] ?? 1),
    default => getAndDisplayTrendingMovies($_GET['page'] ?? 1),
};

require_once ROOT."/templates/header.php";
?>

<div class="container">
    <?= $pageData['content'] ?>
</div>

<?php require_once ROOT."/templates/footer.php"; ?>