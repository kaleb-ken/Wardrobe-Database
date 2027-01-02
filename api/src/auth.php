<?php
/*
*   auth.php
*   ------------
*   Holds functions for holding session data
*/

    function start_session(): void{
        if(session_status() === PHP_SESSION_NONE){
            $secure = (($_SERVER['HTTPS'] ?? '') === 'on')  || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            session_set_cookie_params([
                'httponly' => true,
                'secure'   => $secure,
                'samesite' => 'lax'
            ]);
            session_start();
        }
    }


    function csrf_token(): string {
        start_session();
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    function csrf_check(): void {
        start_session();
        $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(403);
            header('Content-Type: application/json');
            exit(json_encode(['error' => 'Invalid request']));
        }
    }

    function login_attempt(PDO $pdo, string $username, string $password): bool {
        start_session();
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);   // prevents session fixation
            $_SESSION['user_id'] = $user['id'];
            return true;
        }
        return false;
    }

    function logout(): void {
        start_session();
        $_SESSION = [];
        session_destroy();
    }
?>