<?php

declare(strict_types=1);

require_once("Connection.php");
require_once("../models/Note.php");

class NoteDAO {

    public function list() : array {
        $list = array();
        try {
            $connection = Connection::getInstance();
            $sql = "SELECT * FROM notes ORDER BY id DESC LIMIT 30";
            $rs = $connection->prepare($sql);
            $rs->execute();
            while($row = $rs->fetch(PDO::FETCH_OBJ)) {
                $note = new Note();
                $note->setId($row->id);
                $note->setAnnotations($row->annotations);
                array_push($list, $note);
            }
            return $list;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

    public function save(Note $note) : bool {
        try {
            $connection = Connection::getInstance();
            $sql = "INSERT INTO notes (annotations) VALUES (:annotations)";
            $rs = $connection->prepare($sql);
            $rs->bindValue(":annotations", $note->getAnnotations());
            $rs->execute();
            return $rs->rowCount() > 0;
        }
        catch(PDOException $exception) {
            throw $exception;
        }
    }

    public function delete(int $id) : bool {
        try {
            $connection = Connection::getInstance();
            $sql = "DELETE FROM notes WHERE id = :id";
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