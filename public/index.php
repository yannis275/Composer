<?php
define('ROOT', dirname(__DIR__));
require_once ROOT . '/vendor/autoload.php';

define("ENV", parse_ini_file(ROOT."/.env"));

require_once ROOT . '/includes/actions.php';


$page = min(500, max(1, (int) ($_GET['page'] ?? 1)));
$pageData = match ($_GET['action'] ?? 'trending') {
    'detail' => getAndDisplayMovieDetail($_GET['id']),
    'search' => getAndDisplaySearchResults($_GET['query'] ?? '', $page),
    default => getAndDisplayTrendingMovies($page),
};

require_once ROOT."/templates/header.php";
?>

<div class="container">
    <?= $pageData['content'] ?>
</div>

<?php require_once ROOT."/templates/footer.php"; ?>