<?php
// Page-specific data
$pageTitle = "Careers — Roha Medical Campus";
$activeNav = "career";

require 'header-other.php';
?>

<style>
<?php require './components/career/career.css'; ?>
</style>

<!-- Careers Page Components -->
<?php
    include './components/career/hero.php';
    include './components/career/why-roha.php';
    include './components/career/culture.php';
    include './components/career/positions.php';
    include './components/career/form.php';
?>

<?php require 'footer-home.php'; ?>
