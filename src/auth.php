<?php

/*
*   auth.php
*   ------------
*   Holds functions for holding session data
*/

class Auth {
    public fucntion __construct(){}

    public function start_session(): void{
        if(session_status() === PHP_SESSION_NONE){
            $secure = (($_SERVER['HTTPS'] ?? '') === 'on')  || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            session_set_cookie_params([
                'httponly' => true,
                'secure'   => $secure,
            ]);
            session_start();
        }
    }
}   

?>