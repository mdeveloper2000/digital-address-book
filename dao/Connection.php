<?php

declare(strict_types=1);

class Connection {

    private static ?PDO $instance = null;

    public static function getInstance() : PDO {
        $dbname = "digital_address_book";
        $dbhost = "localhost";
        $dbuser = "";
        $dbpassword = "";
        if(self::$instance === null) {
            try {
                self::$instance = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8", $dbuser, $dbpassword);
            }
            catch(PDOException $exception) {
                throw $exception;
            }
        }
        return self::$instance;
    }
    
}