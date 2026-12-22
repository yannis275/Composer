<?php
require_once __DIR__ . '/tmdbClient.php';
require_once __DIR__ . '/htmlMarker.php';

function getAndDisplayTrendingMovies($page = 1)
{
    $guzzleClient = getTMDBGuzzleClient();
    $apiResult = getTrendingMovies($guzzleClient, $page);

    if ($page > $apiResult['total_pages'] && $apiResult['total_pages'] > 0) {
        header('Location: ' . buildPageUrl($apiResult['total_page']));
        exit;
    }

    return [
        'title' => 'Nouveauté - Page ' . $page,
        'content' => makeMovieGallery($apiResult['results']) . makePagination($page, $apiResult['total_pages'])
    ];
}

function getAndDisplayMovieDetail(string|int $movieId)
{
    $guzzleClient = getTMDBGuzzleClient();

    $apiResult = getMovieDetail($guzzleClient, $movieId);

    return [
        'title' => $apiResult['original_title'],
        'content' => makeMovieDetail($apiResult)
    ];
}

function getAndDisplaySearchResults(string $query, int $page = 1)
{
    if (empty(trim($query))) {
        header('Location: /public/');
        exit;
    }
    $guzzleClient = getTMDBGuzzleClient();
    $apiResult = searchMovies($guzzleClient, $query, $page);
if ($page > $apiResult['total_pages'] && $apiResult['total_pages'] >0) {
    header('Location: ' . buildPageUrl($apiResult['total_pages'], [
        'action' => 'search',
        'query' => $query 
    ]), true, 301);
    exit;
}

    $content = makeSearchResultsHeader($query, $apiResult['total_results']);
    $content .= makeMovieGallery($apiResult['results']);

    if ($apiResult['total_pages'] > 1) {
        $content .= makePagination($page, $apiResult['total_pages'], ['action' => 'search', 'query' => $query]);
    }
    return [
        'title' => 'Résultats de recherche pour : ' . $query . ' - Page ' . $page,
        'content' => $content
    ];
}
