<?php
require_once 'config.php';

function search_tmdb($query, $type = 'movie') {
    $url = "https://api.themoviedb.org/3/search/{$type}?api_key=" . TMDB_API_KEY . "&query=" . urlencode($query);
    return json_decode(file_get_contents($url), true);
}

function get_movie_details($tmdb_id) {
    $url = "https://api.themoviedb.org/3/movie/{$tmdb_id}?api_key=" . TMDB_API_KEY;
    return json_decode(file_get_contents($url), true);
}

function get_series_details($tmdb_id) {
    $url = "https://api.themoviedb.org/3/tv/{$tmdb_id}?api_key=" . TMDB_API_KEY;
    return json_decode(file_get_contents($url), true);
}

function get_season_details($tmdb_id, $season_number) {
    $url = "https://api.themoviedb.org/3/tv/{$tmdb_id}/season/{$season_number}?api_key=" . TMDB_API_KEY;
    return json_decode(file_get_contents($url), true);
}
?>