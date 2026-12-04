<?php
include('../config/database.php');

$cat    = !empty($_GET['cat'])    ? $_GET['cat']    : '';
$subcat = !empty($_GET['subcat']) ? $_GET['subcat'] : '';
$cat    = preg_replace('/[^a-zA-Z0-9\-_]/', '', $cat);
$subcat = preg_replace('/[^a-zA-Z0-9\-_]/', '', $subcat);

$allowedCats = ['contact', 'website-setting', 'website-admin', 'setting'];

if (!empty($cat) && !empty($subcat)) {
    if (!in_array($cat, $allowedCats)) {
        echo "<div class='alert alert-danger'>Access denied.</div>";
        exit;
    }

    if ($cat == 'website-setting' && $subcat == 'add-website-menu') {
        include('../scripts/multilevel-script.php');
    }

    $sub = explode('-', $subcat);
    if ($sub[0] == 'add') {
        $val = [];
        foreach ($sub as $value) {
            if ($value == $sub[0]) continue;
            $val[] = $value;
        }
        $filePath = '../modules/' . $cat . '/' . implode('-', $val) . '.php';
    } else {
        $filePath = '../modules/' . $cat . '/' . $subcat . '.php';
    }

    $projectRoot = realpath(__DIR__ . '/..');
    $resolved    = realpath($filePath);

    if ($resolved && strpos($resolved, $projectRoot) === 0 && file_exists($resolved)) {
        include($resolved);
    } else {
        echo "<div class='alert alert-warning'>Page not found: " . htmlspecialchars($subcat) . "</div>";
    }
} else {
    echo "<h1 class='text-success text-center mt-4'>Welcome To Admin Panel</h1>";
}
