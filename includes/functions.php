<?php
session_start();

// DATA USER DUMMY (HARDCODED)
$users_db = [
    [
        'username' => 'admin',
        'password' => 'admin123',
        'role' => 'admin',
        'name' => 'Administrator',
        'avatar' => 'https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff'
    ],
    [
        'username' => 'user',
        'password' => 'user123',
        'role' => 'user',
        'name' => 'Rija Maulana',
        'avatar' => 'https://ui-avatars.com/api/?name=Rija+Maulana&background=random'
    ]
];

define('DATA_PATH', __DIR__ . '/../data/');

// --- FUNGSI UMUM ---
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

// --- FUNGSI FILE HANDLING (JSON) ---
function getJSON($filename) {
    $path = DATA_PATH . $filename;
    if (!file_exists($path)) return [];
    $data = file_get_contents($path);
    return json_decode($data, true) ?? [];
}

function saveJSON($filename, $data) {
    file_put_contents(DATA_PATH . $filename, json_encode($data, JSON_PRETTY_PRINT));
}

// --- FUNGSI KAMAR (CRUD) ---
function getRooms() {
    return getJSON('rooms.json');
}

function addRoom($name, $price, $desc, $img) {
    $rooms = getRooms();
    $newRoom = [
        'id' => uniqid(),
        'name' => $name,
        'price' => (int)$price,
        'desc' => $desc,
        'img' => $img
    ];
    $rooms[] = $newRoom;
    saveJSON('rooms.json', $rooms);
}

function deleteRoom($id) {
    $rooms = getRooms();
    $rooms = array_filter($rooms, function($r) use ($id) {
        return $r['id'] !== $id;
    });
    saveJSON('rooms.json', array_values($rooms));
}

function getRoomById($id) {
    $rooms = getRooms();
    foreach ($rooms as $r) {
        if ($r['id'] == $id) return $r;
    }
    return null;
}

// --- FUNGSI FASILITAS ---
function getFacilities() {
    return getJSON('facilities.json');
}

// --- FUNGSI BOOKING ---
function addBooking($userId, $userName, $roomId, $roomName, $checkin, $checkout, $totalPrice) {
    $bookings = getJSON('bookings.json');
    $bookings[] = [
        'id' => 'INV-' . strtoupper(uniqid()),
        'user_id' => $userId,
        'user_name' => $userName,
        'room_id' => $roomId,
        'room_name' => $roomName,
        'checkin' => $checkin,
        'checkout' => $checkout,
        'total_price' => $totalPrice,
        'status' => 'Pending',
        'date_created' => date('Y-m-d H:i:s')
    ];
    saveJSON('bookings.json', $bookings);
}

function getBookings() {
    return getJSON('bookings.json');
}

function getUserBookings($userId) {
    $all = getBookings();
    return array_filter($all, function($b) use ($userId) {
        return $b['user_id'] == $userId;
    });
}

// --- AUTHENTICATION ---
function checkAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirect('../index.php?msg=login_required');
    }
}

function checkUser() {
    if (!isset($_SESSION['role'])) {
        redirect('../index.php?msg=login_required');
    }
}
?>