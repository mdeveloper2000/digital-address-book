<?php

declare(strict_types=1);

require_once("Connection.php");
require_once("../models/Contact.php");

class ContactDAO {

    public function list(int $quantity, ?string $search) : array {
        $list = array();
        try {
            $connection = Connection::getInstance();
            if($search === "" || $search === null) {
                $sql = "SELECT * FROM contacts ORDER BY id DESC LIMIT :quantity";
                $rs = $connection->prepare($sql);
                $rs->bindValue(":quantity", (int)$quantity, PDO::PARAM_INT);
            }
            else {
                $sql = "SELECT * FROM contacts WHERE name LIKE :name ORDER BY id DESC LIMIT :quantity";
                $rs = $connection->prepare($sql);
                $rs->bindValue(":name", "%" . $search . "%");
                $rs->bindValue(":quantity", (int)$quantity, PDO::PARAM_INT);
            }
            $rs->execute();
            while($row = $rs->fetch(PDO::FETCH_OBJ)) {
                $contact = new Contact();
                $contact->setId($row->id);
                $contact->setName($row->name);
                $contact->setTelephone($row->telephone);
                $contact->setEmail($row->email);
                $contact->setPicture($row->picture);
                array_push($list, $contact);
            }
            return $list;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

    public function save(Contact $contact) : bool {
        try {
            $connection = Connection::getInstance();
            $sql = "SELECT id FROM contacts WHERE email = :email";
            $rs = $connection->prepare($sql);
            $rs->bindValue(":email", $contact->getEmail());
            $rs->execute();
            $row = $rs->fetch(PDO::FETCH_OBJ);
            if($row) return false;
            $sql = "INSERT INTO contacts (name, telephone, email, picture) VALUES (:name, :telephone, :email, :picture)";
            $rs = $connection->prepare($sql);
            $rs->bindValue(":name", $contact->getName());
            $rs->bindValue(":telephone", $contact->getTelephone());
            $rs->bindValue(":email", $contact->getEmail());
            $rs->bindValue(":picture", $contact->getPicture());
            $rs->execute();
            return $rs->rowCount() > 0;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }
    
    public function update(Contact $contact) : bool {
        try {
            $connection = Connection::getInstance();
            if($contact->getPicture() === null) {
                $sql = "UPDATE contacts SET name = :name, telephone = :telephone, email = :email WHERE id = :id";
                $rs = $connection->prepare($sql);
                $rs->bindValue(":name", $contact->getName());
                $rs->bindValue(":telephone", $contact->getTelephone());
                $rs->bindValue(":email", $contact->getEmail());
                $rs->bindValue(":id", $contact->getId());
                $rs->execute();
                return true;
            }
            else {
                $sql = "UPDATE contacts SET name = :name, telephone = :telephone, email = :email, picture = :picture WHERE id = :id";
                $rs = $connection->prepare($sql);
                $rs->bindValue(":name", $contact->getName());
                $rs->bindValue(":telephone", $contact->getTelephone());
                $rs->bindValue(":email", $contact->getEmail());
                $rs->bindValue(":picture", $contact->getPicture());
                $rs->bindValue(":id", $contact->getId());
                $rs->execute();
                return true;
            }
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

    public function getPictureById(int $id) : string {
        try {
            $picture = "";
            $connection = Connection::getInstance();
            $sql = "SELECT picture FROM contacts WHERE id = :id";
            $rs = $connection->prepare($sql);
            $rs->bindValue(":id", $id);
            $rs->execute();
            $row = $rs->fetch(PDO::FETCH_OBJ);
            if($row) $picture = $row->picture;
            return $picture;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

    public function delete(int $id) : bool {
        try {
            $connection = Connection::getInstance();
            $sql = "DELETE FROM contacts WHERE id = :id";
            $rs = $connection->prepare($sql);
            $rs->bindValue(":id", $id);
            $rs->execute();
            return $rs->rowCount() > 0;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

}