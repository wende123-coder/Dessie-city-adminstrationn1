<?php

include('../config/database.php');

$cat    = !empty($_GET['cat'])    ? $_GET['cat']    : '';
$subcat = !empty($_GET['subcat']) ? $_GET['subcat'] : '';

// Whitelist of allowed category folders — prevents path traversal
$allowedCats = [
    'contact',
    'website-setting',
    'website-content',
    'website-admin',
    'setting',
];

// Sanitise: strip anything that is not alphanumeric, dash, or underscore
$cat    = preg_replace('/[^a-zA-Z0-9\-_]/', '', $cat);
$subcat = preg_replace('/[^a-zA-Z0-9\-_]/', '', $subcat);

if (!empty($cat) && !empty($subcat)) {

    // Reject categories not on the whitelist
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
        foreach ($sub as $key => $value) {
            if ($value == $sub[0]) continue;
            $val[] = $value;
        }
        $filePath = '../' . $cat . '/' . implode('-', $val) . '.php';
    } else {
        $filePath = '../' . $cat . '/' . $subcat . '.php';
    }

    // Final safety: ensure the resolved real path stays inside the project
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
