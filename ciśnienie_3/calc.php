<?php
require_once dirname(__FILE__) . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    $page_title = 'Logowanie do systemu';
    $page_description = 'Zaloguj się, aby obliczyć ciśnienie (p = F / A)';
    include _ROOT_PATH . '/login_view.php';
    exit();
}

$userData = unserialize($_SESSION['user']);
$role = $userData['role'];
$login = $userData['login'];

function getCalcParams(&$form) {
    $form['f'] = isset($_REQUEST['f']) ? trim($_REQUEST['f']) : null;
    $form['a'] = isset($_REQUEST['a']) ? trim($_REQUEST['a']) : null;
}

function validateCalc(&$form, &$messages) {
    if (!isset($form['f']) && !isset($form['a'])) {
        return false;
    }

    if ($form['f'] === null || $form['f'] === '') {
        $messages[] = 'Nie podano siły (F)';
    }
    if ($form['a'] === null || $form['a'] === '') {
        $messages[] = 'Nie podano powierzchni (A)';
    }

    if (count($messages) > 0) {
        return false;
    }

    if (!is_numeric($form['f'])) {
        $messages[] = 'Siła (F) nie jest prawidłową liczbą';
    }
    if (!is_numeric($form['a'])) {
        $messages[] = 'Powierzchnia (A) nie jest prawidłową liczbą';
    }

    if (count($messages) > 0) {
        return false;
    }

    if (floatval($form['a']) == 0) {
        $messages[] = 'Powierzchnia (A) nie może wynosić 0!';
        return false;
    }

    return true;
}

function processCalc(&$form, &$messages, &$result, $role) {
    $f = floatval($form['f']);
    $a = floatval($form['a']);
    $pressure = $f / $a;

    $highPressureLimit = 1000;

    if ($pressure > $highPressureLimit && $role !== 'admin') {
        $messages[] = 'Ciśnienie powyżej ' . $highPressureLimit . ' Pa (wynik: ' . $pressure . ' Pa) może obliczyć wyłącznie użytkownik z rolą admin!';
        return;
    }

    $result = $pressure;
}

$form = array();
$messages = array();
$result = null;

getCalcParams($form);
if (validateCalc($form, $messages)) {
    processCalc($form, $messages, $result, $role);
}

$page_title = 'Kalkulator Ciśnienia';
$page_description = 'Wzór: p = F / A (limit dla roli user: do 1000 Pa)';

include _ROOT_PATH . '/calc_view.php';
?>