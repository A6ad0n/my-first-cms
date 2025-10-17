<?php

class User {
    public $id = null;

    public $username = null;
    public $password = null;
    public $active = null; 

    public function __construct($data = array()) {
        if (isset($data['id'])) $this->id = (int)$data['id'];
        if (isset($data['username'])) $this->username = $data['username'];
        if (isset($data['password'])) $this->password = $data['password'];
        if (isset($data['active'])) $this->active = $data['active'];
    }
    
    public function createFormValues($params) {
        $this->__construct($params);
    }

    public static function getById($id) {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT * FROM users WHERE id = :id";
        $st = $conn->prepare($sql);
        $st->bindValue(":id", $id, PDO::PARAM_INT);
        $st->execute();
        $row = $st->fetch();
        $conn = null;
        if ($row)
            return new User($row);
    }

    public static function getList($numRows=1000000, $order="username ASC") {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $fromPart = "FROM users";
        $sql = "SELECT * $fromPart ORDER BY $order LIMIT :numRows";
        $st = $conn->prepare($sql);
        $st->bindValue(":numRows", $numRows, PDO::PARAM_INT);
        $st->execute();

        $list = array();
        while ($row = $st->fetch()) {
            $list[] = new User($row);
        }

        $sql = "SELECT COUNT(*) AS totalRows $fromPart";
        $totalRows = $conn->query($sql)->fetch();
        $conn = null;
        return (array("result" => $list, "totalRows" => $totalRows[0]));
    }

    public function insert() {
        if (!is_null($this->id))
            trigger_error( "User::insert(): Collision of inserted user's id");

        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "INSERT INTO users (username, password, active) VALUES (:username, :password, :active)";
        $st = $conn->prepare($sql);
        $st->bindValue(":username", $this->username, PDO::PARAM_STR);
        $st->bindValue(":password", $this->password, PDO::PARAM_STR);
        $st->bindValue(":active", $this->active, PDO::PARAM_INT);
        $st->execute();
        $this->id = $conn->lastInsertId();
        $con = null;
    }

    public function update() {
        if (is_null($this->id))
            trigger_error("User::update(): Update the user with null id");

        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "UPDATE users SET username=:username, password=:password, active=:active WHERE id=:id";
        $st = $conn->prepare($sql);
        $st->bindValue(":username", $this->username, PDO::PARAM_STR);
        $st->bindValue(":password", $this->password, PDO::PARAM_STR);
        $st->bindValue(":active", $this->active, PDO::PARAM_INT);
        $st->bindValue(":id", $this->id, PDO::PARAM_INT);
        $st->execute();
        $con = null;
    }

    public function delete() {
        if (is_null($this->id)) 
            trigger_error("User::delete(): Delete the user with null id");

        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "DELETE FROM users WHERE id=:id LIMIT 1";
        $st = $conn->prepare($sql);
        $st->bindValue(":id",$this->id, PDO::PARAM_INT);
        $st->execute();
        $conn = null;
    }
}