<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save income
    if (isset($_POST['income'])) {
        $_SESSION['income'] = floatval($_POST['income']);
        $_SESSION['spending'] = 0;
        $_SESSION['balance'] = $_SESSION['income'];
        echo 'session_saved';
        exit;
    }

    // Save spending
    if (isset($_POST['spending'])) {
        $new_spending = floatval($_POST['spending']);
        $_SESSION['spending'] += $new_spending;
        $_SESSION['balance'] = $_SESSION['income'] - $_SESSION['spending'];

        if (isset($_POST['category'])) {
            $category = $_POST['category'];
            if (!isset($_SESSION['categories'])) {
                $_SESSION['categories'] = [];
            }
            $_SESSION['categories'][$category] = ($_SESSION['categories'][$category] ?? 0) + $new_spending;
        }

        if (!empty($_SESSION['categories'])) {
            arsort($_SESSION['categories']);
            $top_category = strtolower(array_key_first($_SESSION['categories']));
            $_SESSION['top_spending'] = $top_category;

            $file = 'category_report.json';
            $report = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

            if (!isset($report[$top_category])) {
                $report[$top_category] = 0;
            }

            if (!isset($_SESSION['last_logged_category']) || $_SESSION['last_logged_category'] !== $top_category) {
                $report[$top_category]++;
                $_SESSION['last_logged_category'] = $top_category;
            }

            file_put_contents($file, json_encode($report));
        }

        echo 'session_saved';
        exit;
    }
}

// If neither income nor spending
echo 'no_data';
?>