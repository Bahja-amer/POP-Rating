<?php

class Movie {
    private $movie;
    private $TVshow;
    private $title;
    private $releaseYear;
    private $pgRating;
    private $genre;
    private $timeDuration;
    private $titlePoster;
    private $description;
    private $score;
    private $director;
    private $actors;
    private $externalReviews;
    
    public function __construct($movie, $TVshow, $title, $releaseYear, $pgRating, $genre, $timeDuration, $titlePoster, $description, $score, $director, $actors, $externalReviews = []) {
        $this->movie = $movie;
        $this->TVshow = $TVshow;
        $this->title = $title;
        $this->releaseYear = $releaseYear;
        $this->pgRating = $pgRating;
        $this->genre = $genre;
        $this->timeDuration = $timeDuration;
        $this->titlePoster = $titlePoster;
        $this->description = $description;
        $this->score = $score;
        $this->director = $director;
        $this->actors = $actors;
        $this->externalReviews = $externalReviews;
    }
    
    public function printMovieCard() {
        $titleEncoded = urlencode($this->title);
        $linkTarget = $this->movie ? "movieDetails.php" : "tvshowDetails.php"; // 🔥 Dynamic routing
        
        echo "
    <div class='movie-card' style='
        border: 1px solid #ccc;
        padding: 20px;
        width: 300px;
        margin: 20px;
        display: inline-block;
        text-align: center;
        font-family: Arial, sans-serif;
        background-color: #ffffff;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
        transition: transform 0.3s;
    ' onmouseover=\"this.style.transform='scale(1.05)'\" onmouseout=\"this.style.transform='scale(1)'\">
        <a href='{$linkTarget}?title={$titleEncoded}' style='text-decoration: none; color: inherit;'>
            <img src='{$this->titlePoster}' alt='Poster for {$this->title}' style='width: 100%; height: auto; border-radius: 8px; border: 1px solid #aaa;'>
            <h3 style='margin: 15px 0; font-size: 1.4rem;'>{$this->title}</h3>
            <p style='margin: 6px 0;'><strong>Genre:</strong> {$this->genre}</p>
            <p style='margin: 6px 0;'><strong>Rating:</strong> {$this->pgRating}</p>
            <p style='margin: 6px 0;'><strong>Score:</strong> {$this->score}/10</p>
        </a>
    </div>";
    }
    
    public function printMovieDetails() {
        echo "
        <div class='movie-details' style='max-width: 900px; margin: 0 auto; font-family: Arial, sans-serif; padding: 20px;'>
        
            <h2 style='text-align: center; margin-bottom: 30px;'>{$this->title}</h2>
            
            <div style='display: flex; justify-content: space-between; gap: 20px;'>
                <div>
                    <p><strong>Release Year:</strong> {$this->releaseYear}</p>
                    <p><strong>PG-Rating:</strong> {$this->pgRating}</p>
                    <p><strong>Genre:</strong> {$this->genre}</p>
                    <p><strong>Time Duration:</strong> {$this->timeDuration}</p>
                </div>
                <div>
                    <img src='{$this->titlePoster}' alt='Poster for {$this->title}' style='width: 200px; height: auto; border: 2px solid #ccc;'>
                </div>
            </div>
            
            <div style='margin-top: 25px; padding: 15px; border: 1px dashed #999;'>
                <h3 style='margin-bottom: 10px;'>Title Summary</h3>
                <p>{$this->description}</p>
            </div>
            
            <div style='margin-top: 30px;'>
                <p><strong>Director:</strong> {$this->director}</p>
                <p><strong>Actors:</strong> " . implode(", ", $this->actors) . "</p>
            </div>";
        
        // 🌐 External Reviews Section
        if (!empty($this->externalReviews)) {
            echo "<div style='margin-top: 30px;'>
                    <h3>🌍 External Reviews:</h3>
                    <ul style='list-style-type: none; padding-left: 0;'>";
            foreach ($this->externalReviews as $review) {
                $site = htmlspecialchars($review['site']);
                $url = htmlspecialchars($review['url']);
                echo "<li><a href='{$url}' target='_blank' style='color: #007bff; text-decoration: none;'>{$site}</a></li>";
            }
            echo "</ul></div>";
        }
        
        echo "</div>";
    }
    
    // ✅ This is the part we’re adding:
    public function getTitle() {
        return $this->title;
    }
}
?>
