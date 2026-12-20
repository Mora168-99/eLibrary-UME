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
    function hasRule($rules){
        if(!isLoggedIn()){
            return false;
        }
        if(!is_array($rules)){
            $rules = [$rules];
        }
        return in_array($_SESSION['rule'] ?? '' , $rules, true);
    }

    function requireRule($rules){
        requireLogin();

        if(!hasRule($rules)){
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
            'full_name' => $_SESSION['full_name'] ?? '',
            'email' => $_SESSION['email'] ?? '',
            'rule' => $_SESSION['rule'] ?? ''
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
    function redirectByRule(){
        if(!isLoggedIn()){
            // header('Location: /eLibrary/Public/login.php');
            header('Location: /eLibrary-UME/Public/login.php');
            exit;
        }
        $rule = $_SESSION['rule'] ?? '';

        switch($rule){
            case 'Admin' :
                header('Location: /eLibrary-UME/Public/admin/dashboard.php');
                break;
            
            case 'Librarian':
                // header('Location: /eLibrary-UME/Public/librarain/dashboard.php');
                header('Location: /eLibrary-UME/Public/librarian/dashboard.php');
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