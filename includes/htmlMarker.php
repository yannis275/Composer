<?php
// TODO: Définir les constantes suivantes
define('IMG_WIDTH', 200);
define('MOVIE_TITLE_MAX_LENGTH', 50);
define('MOVIE_OVERVIEW_MAX_LENGHT', 150);

function makeMovieCard(array $movieArray): string
{
    $truncateText = fn($text, $maxLength) => strlen($text) > $maxLength ? substr($text, 0, $maxLength) . '...' : $text;

    $data = [
        'imgWidth' => IMG_WIDTH,
        'posterPath' => htmlspecialchars($movieArray['poster_path'] ?? ''),
        'title' => htmlspecialchars($truncateText($movieArray['title'], MOVIE_TITLE_MAX_LENGTH)),
        'overview' => htmlspecialchars($truncateText($movieArray['overview'], MOVIE_OVERVIEW_MAX_LENGHT)),
        'id' => (int) $movieArray['id']
    ];
    return sprintf(

        '<div class="card h-100">
        <img src = "https://image.tmdb.org/t/p/w500%s" width="%d" class="card-img-top" alt="%s">
        <div class="card-body">
        <h5 class="card-title">%s</h5>
        <p class="card-text">%s</p>
        <a href="?action=detail&id=%d" class="btn btn-primary">Voir les détails</a>
        </div>
        </div>',

        $data['posterPath'],
        $data['imgWidth'],
        $data['title'],
        $data['title'],
        $data['overview'],
        $data['id']
    );
}

function makeMovieGallery(array $movies): string
{
    $html = '<div class="row g-3';

    foreach ($movies as $movie) {
        $html .= '<div class="col-3">';
        $html .= makeMovieCard($movie);
        $html .= '</div>';
    }

    $html .= '</div>';

    return $html;
}

function buildPageUrl(int $page, array $params = []): string
{
    $params['page'] = $page;
    return '?' . http_build_query($params);
}

function calculatePageRange(int $currentPage, int $totalPages, int $maxVisible = 5): array
{
    $startPage = max(1, $currentPage - floor($maxVisible / 2));
    $endPage = min($totalPages, $startPage + $maxVisible - 1);

    // Ajuster le début si on est près de la fin
    if ($endPage - $startPage + 1 < $maxVisible) {
        $startPage = max(1, $endPage - $maxVisible + 1);
    }

    return ['start' => $startPage, 'end' => $endPage];
}

function makePagination(int $currentPage, int $totalPages, array $queryParams = []): string
{
    $pagination = '<nav aria-label="Pagination">
               <ul class="pagination justify-content-center">';
    $prevDisabled = $currentPage <= 1 ? 'disabled' : '';
    $prevPage = $currentPage - 1;
    $queryParams['page'] = $prevPage;
    $prevUrl = '?' . http_build_query($queryParams);

    $pagination .= sprintf(
        '<li class="page-item %s">
                <a class="page-link" href="%s">Précédent</a>
                </li>',
        $prevDisabled,
        $prevUrl
    );

    $pageRange = calculatePageRange($currentPage, $totalPages);
    $startPage = $pageRange['start'];
    $endPage = $pageRange['end'];


    if ($currentPage > 3) {
        $pagination .= '<li class="page-item"><a class="page-link" href="'  . buildPageUrl(1, $queryParams) . '">1</a></li>';

        if ($currentPage > 4) {
            $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    for ($page = $startPage; $page <= $endPage; $page++) {
        $queryParams['page'] = $page;
        $pageUrl = '?' . http_build_query($queryParams);
        $active = $page === $currentPage ? 'active' : '';

        $pagination .= sprintf(
            '<li class="page-item %s">
                    <a class="page-link" href="%s">%d</a>
                    </li>',
            $active,
            $pageUrl,
            $page
        );
    }

    if ($currentPage < $totalPages - 2) {
        if ($currentPage < $totalPages - 3) {
            $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $pagination .= '<li class="page-item"><a class="page-link" href="' . buildPageUrl($totalPages, $queryParams) . '">' . $totalPages . '</a></li>';
    }

    $nextDisabled = $currentPage >= $totalPages ? 'disabled' : '';
    $nextPage = $currentPage + 1;
    $queryParams['page'] = $nextPage;
    $nextUrl = '?' . http_build_query($queryParams);
    $pagination .= sprintf(
        '<li class="page-item %s">
                <a class="page-link" href="%s">Suivant</a>
                </li>',
        $nextDisabled,
        $nextUrl
    );

    $pagination .= '</ul></nav>';
    return $pagination;
}

function makeSearchResultsHeader(string $query, int $totalResults): string
{
    $html = sprintf(
        '<div class="alert alert-info">
        <h4>Résultats pour "%s"</h4>
        <p>%d film(s) trouvé(s)</p>
        </div>',
        htmlspecialchars($query),
        $totalResults
    );
    if ($totalResults === 0) {
        $html .= '<p><a href="/">Retour à l\'accueil</a></p>';
    }
    return $html;
}

function makeMovieDetail(array $movieData): string
{
    if (empty($movieData['title'])) {
        return "<div class='alert alert-danger'>Erreur : Données du film invalides</div>";
    }
    $formatGenres = fn($genres) => !empty($genres) ? implode(', ', array_column($genres, 'name')) : 'Non renseigné';
    $formatCompanies = fn($companies) => !empty($companies) ? implode(', ', array_column($companies, 'name')) : 'Non renseigné';
    $formatCountries = fn($countries) => !empty($countries) ? implode(', ', array_column($countries, 'name')) : 'Non renseigné';
    $formatLanguages = fn($languages) => !empty($languages) ? implode(', ', array_column($languages, 'english_name')) : 'Non renseigné';
    $formatRuntime = fn($runtime) => !empty($runtime) ? floor($runtime / 60) . 'h' .  ($runtime % 60) : 'Non renseigné';
    $formatBudget = fn($budget) => !empty($budget) ? number_format($budget, 0, ',', ' ') . ' $' : 'Non renseigné';

    $data = [
        'title' => htmlspecialchars($movieData['title']),
        'tagline' => htmlspecialchars($movieData['tagline'] ?? ''),
        'releaseDate' => $movieData['release_date'] ?? 'Non renseigné',
        'originalTitle' => htmlspecialchars($movieData['original_title'] ?? ''),
        'status' => htmlspecialchars($movieData['status'] ?? 'Non renseigné'),
        'originalLanguage' => strtoupper($movieData['original_language'] ?? ''),
        'adult' => ($movieData['adult'] ?? false) ? 'Oui' : 'Non',
        'voteAverage' => number_format($movieData['vote_average'] ?? 0, 1),
        'voteCount' => number_format($movieData['vote_count'] ?? 0, 0, ',', ' '),
        'popularity' => number_format($movieData['popularity'] ?? 0, 1),
        'tmdbId' => (int) $movieData['id'],
        'overview' => htmlspecialchars($movieData['overview'] ?? 'Aucun synopsis disponible'),
        'posterPath' => htmlspecialchars($movieData['poster_path'] ?? ''),
        'backdropPath' => htmlspecialchars($movieData['backdrop_path'] ?? ''),
        'genres' => $formatGenres($movieData['genres'] ?? []),
        'companies' => $formatCompanies($movieData['production_companies'] ?? []),
        'countries' => $formatCountries($movieData['production_countries'] ?? []),
        'languages' => $formatLanguages($movieData['spoken_languages'] ?? []),
        'runtime' => $formatRuntime($movieData['runtime'] ?? null),
        'budget' => $formatBudget($movieData['budget'] ?? null),
        'revenue' => $formatBudget($movieData['revenue'] ?? null),
        'homepage' => htmlspecialchars($movieData['homepage'] ?? ''),
        'imdbId' => $movieData['imdb_id'] ?? '',
    ];

    $collectionSection = '';
    if (!empty($movieData['belongs_to_collection'])) {
        $collectionSection = sprintf(
            '<p><strong>Collection :</strong> %s</p>',
            htmlspecialchars($movieData['belongs_to_collection']['name'])
        );
    }

    $imdbLink = !empty($data['imdbId']) ? "<a href='https://www.imdb.com/title/{$data['imdbId']}' target='_blank'>Voir sur IMDB</a>" : '';
    $homepageLink = !empty($data['homepage']) ? "<a href='{$data['homepage']}' target='_blank'>Site officiel</a>" : '';

    return sprintf(
        '<div class="container">
        <img src="https://image.tmdb.org/t/p/w1280%s" class="img-fluid mb-3" alt="Image de fond du film">
        <h2>%s</h2>
        <img src="https://image.tmdb.org/t/p/w500%s" width="200" class="img-thumbnail" alt="Affiche du film">
        <p>%s</p>
        <p><strong>Date de sortie :</strong> %s</p>
        <p><strong>Titre original :</strong> %s</p>
        <p><strong>Statut :</strong> %s</p>
        <p><strong>Langue originale :</strong> %s</p>
        <p><strong>Contenu adulte :</strong> %s</p>
        <p><strong>Note moyenne :</strong> %s/10</p>
        <p><strong>Nombre de votes :</strong> %s</p>
        <p><strong>Popularité :</strong> %s</p>
        <p><strong>ID TMDB :</strong> %d</p>
        <p><strong>Genres :</strong> %s</p>
        <p><strong>Durée :</strong> %s</p>
        <p><strong>Budget :</strong> %s</p>
        <p><strong>Revenue :</strong> %s</p>
        <p><strong>Société :</strong> %s</p>
        <p><strong>Pays :</strong> %s</p>
        <p><strong>Langues :</strong> %s</p>
        %s
        <div class="mt-4">
        %s
        %s
        </div>
        </div>',
        $data['backdropPath'],
        $data['title'],
        $data['posterPath'],
        $data['overview'],
        $data['releaseDate'],
        $data['originalTitle'],
        $data['status'],
        $data['originalLanguage'],
        $data['adult'],
        $data['voteAverage'],
        $data['voteCount'],
        $data['popularity'],
        $data['tmdbId'],
        $data['genres'],
        $data['runtime'],
        $data['budget'],
        $data['revenue'],
        $data['companies'],
        $data['countries'],
        $data['languages'],
        $collectionSection,
        $imdbLink,
        $homepageLink
    );
}
/**
 * TODO: Créer une fonction makeMovieDetail(array $movieData): string
 * 
 * Cette fonction est complexe et doit générer un HTML détaillé utilisant :
 * - Les fonctions utilitaires pour formater les données
 * - sprintf() avec de nombreux paramètres pour le template HTML
 * - Les données de l'API TMDB directement (backdrop_path, poster_path, etc.)
 * 
 * Fonctions utilitaires à créer dans la fonction :
 * - $formatGenres, $formatCompanies, $formatCountries, $formatLanguages
 * - $formatRuntime pour convertir minutes en heures/minutes  
 * - $formatBudget pour formater les montants
 * 
 * Sections à inclure :
 * - Hero section avec backdrop_path en arrière-plan
 * - Informations principales avec poster_path
 * - Synopsis complet
 * - Informations techniques
 * - Box office (budget/revenue)
 * - Informations de production
 * - Collection si belongs_to_collection existe
 * - Liens externes (IMDB, homepage) si disponibles
 */
