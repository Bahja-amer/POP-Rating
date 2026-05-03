<?php
require_once 'classes/Movie.class.php';

$movies = [];

if (file_exists("movies.json")) {
    $jsonData = file_get_contents("movies.json");
    $movieArray = json_decode($jsonData, true);

    // ✅ Only get movies from the "movies" key
    foreach ($movieArray['movies'] as $movie) {
        $movies[] = new Movie(
            true,                         // isMovie
            false,                        // isTVshow
            $movie["name"],              // title
            $movie["releaseDate"],
            $movie["rating"],
            $movie["genre"],
            $movie["timeDuration"],
            $movie["titlePoster"],
            
            $movie["description"],
            $movie["score"],
            $movie["director"],
            $movie["actors"]
        );
    }
}

// ✅ Print all movie cards
function printMovies() {
    global $movies;
    foreach ($movies as $movie) {
        $movie->printMovieCard();
    }
}

// ✅ Handle request to get single movie details by title
$title = isset($_GET['title']) ? $_GET['title'] : null;

if ($title !== null) {
    foreach ($movies as $movie) {
        if (strtolower($movie->getTitle()) == strtolower($title)) {
            header('Content-Type: application/json');
            echo $movie->toJSON();
            exit;
        }
    }
}

// ❌ If not found, return an empty JSON object
// echo json_encode([]);
?>
