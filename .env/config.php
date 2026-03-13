<?php
define('ALLOW_FREE_KIDS', true);
define('APP_DOMAIN', 'app.thecontentroom.viktohh');


putenv('DB_USER=root');
putenv('DB_PASSWORD=');
putenv('DB_NAME=demo50');

putenv('PRODUCTION_MODE=false');
// Define your TMDB API key here
define('TMDB_API_KEY', '7cbacdc0889524a2280570a11b40c117');

// Define the base URL for TMDB images
define('TMDB_IMAGE_BASE_URL', 'https://image.tmdb.org/t/p/w500');
?>