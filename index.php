<?php
// Configuration & Connection
require_once 'config/db.php';

// Include Header
include 'includes/header.php';

// Main Content Sections
include 'includes/sections/hero.php';
include 'includes/sections/story.php';
include 'includes/sections/characters.php';
include 'includes/sections/bosses.php';
?>

<!-- System/Menu UI Section -->
<?php include 'includes/sections/system_content.php'; ?>
    
<!-- Map Section -->
<?php include 'includes/sections/map.php'; ?>

<!-- Media/Gallery Section -->

<?php
// Include Footer
include 'includes/footer.php';
?>