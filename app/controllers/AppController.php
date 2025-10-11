<?php

require_once( __DIR__ . "/../../core/Database.php");

class AppController{
    private PDO $connection;


    public function __construct( ){
        $this->connection = Database::connection();
    }

    private function checkCredentials( string $userName, string $password ): ?array{
        $checkCredentialsQuery = "  SELECT * FROM USERS U WHERE USERNAME = ? AND PASSWORD = ? ";
        $stmt = $this->connection->prepare( $checkCredentialsQuery );
        $stmt->execute([ $userName, $password ]);
        $userFound = $stmt->fetch( PDO::FETCH_ASSOC );
        if( $userFound !=  null  ){
            return $userFound;
        }
        return null;
    }

    public  function login(): void{
        $userName = trim($_POST['userName']) ?? '';
        $password = trim($_POST['password']) ?? '';
        $checkUser = $this->checkCredentials( $userName, $password );
        if( $checkUser != null ){
            session_start();
            $_SESSION['userName'] = $checkUser['REALNAME'];
            header("Location: ?method=index");
        }
        else{
            header("Location: ?errorMessage=Credenciales inválidas" );
        }
    }

    public function logOut(): void{
        session_start();
        session_destroy();
        header("Location: ?method=index");
    }

    public function openDashboard( ): void{
        $towerNumber = $_GET['towerNumber'] ;
        require_once( __DIR__ . "/../views/TowerDashboard.php");
        //require_once( __DIR__ . "/../views/T" . $towerNumber . "Dashboard.php");
    }



    public function index():void{
        session_start();
        if( !isset( $_SESSION['userName'] )  ){
            require_once( __DIR__ . "/../views/login.php");
        }
        else{
            require_once( __DIR__ . "/../views/dashboard.php");
        }
    }

}
?>