<?php
// --- auth.php ---
// Authentication helpers for session & remember-me tokens

function start_secure_session() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        $httponly = true;
        $path = '/';
        $domain = '';
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => $path,
            'domain' => $domain,
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// --- Remember-me token storage ---
function get_tokens_file() {
    return __DIR__ . DIRECTORY_SEPARATOR . 'remember_tokens.json';
}

function load_tokens() {
    $file = get_tokens_file();
    if (!file_exists($file)) return [];
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function save_tokens($tokens) {
    file_put_contents(get_tokens_file(), json_encode($tokens, JSON_PRETTY_PRINT));
}

function generate_token() {
    return bin2hex(random_bytes(32));
}

function set_remember_cookie($token, $days = 30) {
    $expires = time() + (86400 * $days);
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    setcookie('remember_token', $token, [
        'expires' => $expires,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clear_remember_cookie() {
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    setcookie('remember_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function store_token_for_user($user_id, $email, $name, $token, $days = 30) {
    $tokens = load_tokens();
    $tokens[$token] = [
        'user_id' => $user_id,
        'email' => $email,
        'name' => $name,
        'expires' => time() + (86400 * $days)
    ];
    save_tokens($tokens);
}

function delete_token($token) {
    $tokens = load_tokens();
    if (isset($tokens[$token])) {
        unset($tokens[$token]);
        save_tokens($tokens);
    }
}

function find_user_by_token($token) {
    $tokens = load_tokens();
    if (!isset($tokens[$token])) return null;
    $entry = $tokens[$token];
    if ($entry['expires'] < time()) {
        unset($tokens[$token]);
        save_tokens($tokens);
        return null;
    }
    // Ensure user_id exists before returning
    if (!isset($entry['user_id'])) return null;
    return $entry;
}

// --- Login / Logout ---
function login_user($user_id, $email, $name) {
    start_secure_session();
    $_SESSION['isAuthenticated'] = true;
    $_SESSION['user_id'] = $user_id; // important for orders table
    $_SESSION['userEmail'] = $email;
    $_SESSION['userName'] = $name;
    session_regenerate_id(true);
}

function logout_user() {
    start_secure_session();
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    clear_remember_cookie();
}

// --- Auto login ---
function auto_login_from_cookie() {
    start_secure_session();
    if (!empty($_SESSION['isAuthenticated'])) return true;
    if (empty($_COOKIE['remember_token'])) return false;
    $user = find_user_by_token($_COOKIE['remember_token']);
    if ($user && isset($user['user_id'], $user['email'], $user['name'])) {
        login_user($user['user_id'], $user['email'], $user['name']);
        session_regenerate_id(true);
        return true;
    }
    return false;
}

// --- Authentication checks ---
function require_auth() {
    start_secure_session();
    if (empty($_SESSION['isAuthenticated'])) {
        if (!auto_login_from_cookie()) {
            header('Location: login.php?error=Please+log+in');
            exit;
        }
    }
}

function is_authenticated() {
    start_secure_session();
    return !empty($_SESSION['isAuthenticated']) || auto_login_from_cookie();
}

function redirect_if_authenticated($location = 'dashboard.php') {
    if (is_authenticated()) {
        header('Location: ' . $location);
        exit;
    }
}
?>
