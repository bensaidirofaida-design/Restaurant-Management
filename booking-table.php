<?php
require "config/config.php";
require "libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APPURL . '/booking.php');
    exit;
}

if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Votre session a expiré. Rechargez la page puis réessayez.',
    ];
    header('Location: ' . APPURL . '/booking.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$dateInput = trim($_POST['date_booking'] ?? '');
$numPeople = filter_var($_POST['num_people'] ?? null, FILTER_VALIDATE_INT);
$specialRequest = trim($_POST['special_request'] ?? '');
$bookingDate = DateTime::createFromFormat('Y-m-d\TH:i', $dateInput);
$dateErrors = DateTime::getLastErrors();

if ($name === '' || strlen($name) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !$bookingDate || ($dateErrors !== false && ($dateErrors['warning_count'] || $dateErrors['error_count']))
    || $bookingDate <= new DateTime() || $numPeople === false || $numPeople < 1 || $numPeople > 50
    || strlen($specialRequest) > 5000) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Vérifiez les informations de réservation et choisissez une date future.',
    ];
    header('Location: ' . APPURL . '/booking.php');
    exit;
}

$query = "INSERT INTO bookings (name, email, date_booking, num_people, special_request, status, user_id)
          VALUES (:name, :email, :date_booking, :num_people, :special_request, :status, :user_id)";
$app->insert($query, [
    ':name' => $name,
    ':email' => $email,
    ':date_booking' => $bookingDate->format('Y-m-d H:i:s'),
    ':num_people' => $numPeople,
    ':special_request' => $specialRequest,
    ':status' => 'Pending',
    ':user_id' => $_SESSION['user_id'],
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Votre demande de réservation a été envoyée.',
];
header('Location: ' . APPURL . '/users/bookings.php');
exit;
