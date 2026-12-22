<?php


define('ROOT', dirname(__DIR__));
require_once ROOT . '/vendor/autoload.php';
define("ENV", parse_ini_file(ROOT . "/.env"));
require_once ROOT . "/includes/tmdbClient.php";
require_once ROOT . "/includes/htmlMarker.php";
require_once ROOT . "/includes/actions.php";
// die(ROOT . "/includes/tmdbClient.php");
$page = $_GET['page'] ?? 1;
$tmdbClient = getTMDBGuzzleClient();
$trendingMovies = getTrendingMovies($tmdbClient, $page);
// print_r($trendingMovies);
// $firstTendingMovie = count($trendingMovies["results"]) > 0 ? $trendingMovies["results"][0] : null;
// echo makeMovieCard($firstTendingMovie);
// echo makeMovieGallery($trendingMovies['results']);
// echo makePagination(3, 10);
// echo makeSearchResultsHeader('Film inconnu', 0);
// $detailFirstTrendingMovie = getMovieDetail($tmdbClient, $firstTendingMovie['id']);
// echo makeMovieDetail($detailFirstTrendingMovie);
 foreach ($trendingMovies['results'] as $movie) {
    $movieDetail = getMovieDetail($tmdbClient, $movie['id']);
    echo   makeMovieDetail($movieDetail);
    echo '<hr>';
}

$result = getAndDisplayTrendingMovies();
echo '<h1>' . $result['title'] . '</h1>';
echo $result['content'];

$movieDetailResult = getAndDisplayMovieDetail(550);
echo '<h1>' . $movieDetailResult['title'] . '<h1>';
echo $movieDetailResult['content'];

$searchResult = getAndDisplaySearchResults('Inception');
echo '<hr><h2>TEST RECHERCHE INCEPTION</h2>';
echo '<h3>' . $searchResult['title'] . '</h3>';
echo $searchResult['content'];

?>
<!-- 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
/* 
    if (!is_null($firstTendingMovie)) {
        $detailFirstTrendingMovie = getMovieDetail($tmdbClient, $firstTendingMovie['id']);
        echo "<pre>";
        // print_r($firstTendingMovie);
        // print_r($detailFirstTrendingMovie);
        print_r(array_merge($firstTendingMovie, $detailFirstTrendingMovie));
        echo "</pre>";
    }
    ?>
    <img src="https://image.tmdb.org/t/p/w500/<?= $detailFirstTrendingMovie['poster_path'] ?>" alt="" srcset="">
</body>

</html>
*/