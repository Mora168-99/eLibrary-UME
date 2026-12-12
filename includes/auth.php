<?php 

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }
    function isLoggedIn(){
        return isset ($_SESSION['user_id']);
    }
    function requireLogin(){
        if(!isLoggedIn()){
            header('Location: /eLibrary-UME/Public/login.php');
            exit;
        }
    }
    function requireGuest(){
        if(isLoggedIn()){
            header ('Location: /eLibrary-UME/index.php');
            exit;
        }
    }
    function hasRole($roles){
        if(!isLoggedIn()){
            return false;
        }
        if(!is_array($roles)){
            $roles = [$roles];
        }
        return in_array($_SESSION['roles'] ?? ' ' , $roles, true);
    }

    function requireRole($roles){
        requireLogin();

        if(!hasRole($roles)){
            header('Location: /eLibrary-UME/index.php');
            exit;
        }
    }
    function currentUser(){
        if(!isLoggedIn()){
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'full_name' => $_SESSION['fullname'] ?? '',
            'email' => $_SESSION['email'] ?? '',
            'role' => $_SESSION['role'] ?? ''
        ];
    }
    function logoutUser(){
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
        }
        session_destroy();
    }
    function redirectByRole(){
        if(!isLoggedIn()){
            header('Location: /eLibrary/Public/login.php');
            exit;
        }
        $role = $_SESSION['role' ?? ''];

        switch($role){
            case 'Admin' :
                header('Loaction: /eLibrary-UME/Public/admin/dashboard.php');
                break;
            
            case 'Librarain' :
                header('Location: /eLibrary-UME/Public/librarain/dashboard.php');
                break;
            
            case 'Student' :
                header('Location: /eLibrary-UME/index.php');
                break;
            default :
                header('Location: /eLibrary-UME/index.php');
                break;
        }
        exit;
    }
?>