<?php
// --- data.php ---
// Este archivo maneja puramente los datos y la lógica del backend.

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 1. Datos para la sección DEMO REEL
$reels = [
    0 => [
        'id' => 0,
        'title' => 'Prueba de multitud',
        'type' => 'GENERAL CUT',
        'video_id' => 'rWES6blSicM',
        'desc' => 'Recopilación general de edición y ritmo.'
    ],
    1 => [
        'id' => 1,
        'title' => 'MOTION_FX_V2.Kv',
        'type' => 'VFX / MOTION',
        'video_id' => 'u31qwQUeGuM',
        'desc' => 'Compositing, rotoscopia y motion graphics.'
    ],
    2 => [
        'id' => 2,
        'title' => 'COLOR_GRADE_LOG.mov',
        'type' => 'COLORIST WORK',
        'video_id' => '7wtfhZwyrcc',
        'desc' => 'Trabajo de corrección de color y etalonaje.'
    ]
];

// Lógica para seleccionar el video actual
$currentReelIndex = isset($_GET['reel']) ? (int)$_GET['reel'] : 0;

// Validación simple
if (!isset($reels[$currentReelIndex])) {
    $currentReelIndex = 0;
}
$activeReel = $reels[$currentReelIndex];

// 2. Datos para la sección ARCHIVE_PROJECTS
$blogPosts = [
    [
        'category' => 'MUSIC VIDEO',
        'title' => 'Neon Nights',
        'date' => 'MAR 2024',
        'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1000&auto=format&fit=crop',
        'excerpt' => 'Edición rítmica para banda indie. Sincronización precisa y glitch art.'
    ],
    [
        'category' => 'COMMERCIAL',
        'title' => 'Tech Future',
        'date' => 'FEB 2024',
        'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=1000&auto=format&fit=crop',
        'excerpt' => 'Spot publicitario para startup de IA. Estética limpia y minimalista.'
    ],
    [
        'category' => 'DOCUMENTARY',
        'title' => 'Urban Decay',
        'date' => 'ENE 2024',
        'image' => 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?q=80&w=1000&auto=format&fit=crop',
        'excerpt' => 'Narrativa visual sobre arquitectura brutalista abandonada.'
    ],
    [
        'category' => 'SHORT FILM',
        'title' => 'Protocol Zero',
        'date' => 'DIC 2023',
        'image' => 'https://images.unsplash.com/photo-1626544827763-d516dce335ca?q=80&w=1000&auto=format&fit=crop',
        'excerpt' => 'Cortometraje de ciencia ficción. Ganador de mejor edición local.'
    ]
];

// 3. Lógica del Formulario de Contacto
$formStatus = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitización básica
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $formStatus = 'error_csrf';
    } else {
        if (!empty($name) && !empty($email) && !empty($message)) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                // Simulación de envío exitoso
                $formStatus = 'success';
            } else {
                $formStatus = 'error_email';
            }
        } else {
            $formStatus = 'error';
        }
    }
}
?>