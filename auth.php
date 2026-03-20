<?php
require_once __DIR__ . '/config.php';

// ============================================
//  Session
// ============================================
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('SONATRACH_SESS');
        session_start();
    }
}

// ============================================
//  Vérifier si connecté
// ============================================
function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']);
}

// ============================================
//  Rediriger si non connecté
// ============================================
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /sonatrach-formations/index.php');
        exit;
    }
}

// ============================================
//  Vérifier le rôle
// ============================================
function requireRole(string ...$roles): void {
    requireLogin();
    if (!in_array($_SESSION['user_role'], $roles)) {
        header('Location: /sonatrach-formations/dashboard.php');
        exit;
    }
}

function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isFormateur(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'formateur';
}

function isParticipant(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'participant';
}

// ============================================
//  Connexion utilisateur
// ============================================
function login(string $email, string $password): bool {
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        startSession();
        session_regenerate_id(true);
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_nom']    = $user['nom'] . ' ' . $user['prenom'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['user_mat']    = $user['matricule'];
        return true;
    }
    return false;
}

// ============================================
//  Déconnexion
// ============================================
function logout(): void {
    startSession();
    session_destroy();
    header('Location: /sonatrach-formations/index.php');
    exit;
}

// ============================================
//  Sécurité XSS
// ============================================
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ============================================
//  Flash messages
// ============================================
function setFlash(string $type, string $msg): void {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    startSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
