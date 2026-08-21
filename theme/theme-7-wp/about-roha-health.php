<?php
// Page-specific data
$pageTitle = "About Roha Health — Roha Medical Campus";
$activeNav = "about";

require 'header-other.php';
?>

<style>
<?php require './components/about-roha-health/about-roha-health.css'; ?>
</style>

<!-- About Roha Health Page Components -->
<div class="arh-page">
<?php
    include './components/about-roha-health/hero.php';
    include './components/about-roha-health/about-health.php';
    include './components/about-roha-health/about-group.php';
    // include './components/about-roha-health/leadership.php';
    include './components/about-roha-health/foundation.php';
    include './components/about-roha-health/gallery.php';
?>
</div>

<?php require 'footer-home.php'; ?>
