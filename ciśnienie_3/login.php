<?php
require_once dirname(__FILE__) . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getLoginParams(&$form) {
    $form['login'] = isset($_REQUEST['login']) ? trim($_REQUEST['login']) : null;
    $form['pass']  = isset($_REQUEST['pass'])  ? trim($_REQUEST['pass'])  : null;
}

function validateLogin(&$form, &$messages) {
    if (!isset($form['login']) || !isset($form['pass'])) {
        return false;
    }

    if ($form['login'] === '') {
        $messages[] = 'Nie podano loginu';
    }
    if ($form['pass'] === '') {
        $messages[] = 'Nie podano hasła';
    }

    if (count($messages) > 0) {
        return false;
    }

    if ($form['login'] === 'admin' && $form['pass'] === 'admin') {
        $_SESSION['user'] = serialize(array('login' => 'admin', 'role' => 'admin'));
        return true;
    }
    if ($form['login'] === 'user' && $form['pass'] === 'user') {
        $_SESSION['user'] = serialize(array('login' => 'user', 'role' => 'user'));
        return true;
    }

    $messages[] = 'Niepoprawny login lub hasło';
    return false;
}

$form = array();
$messages = array();

getLoginParams($form);

if (!validateLogin($form, $messages)) {
    $page_title = 'Logowanie do systemu';
    $page_description = 'Zaloguj się, aby obliczyć ciśnienie (p = F / A)';
    include _ROOT_PATH . '/login_view.php';
} else {
    header("Location: " . _APP_URL . "/index.php");
    exit();
}
?>