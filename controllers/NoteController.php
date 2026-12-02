<?php

header("Content-Type: application/json");

require_once("../dao/Connection.php");
require_once("../dao/NoteDAO.php");
require_once("../models/Note.php");

$query = filter_input(INPUT_POST, "query");

if($query === "list") {
    getList();
}
else if($query === "save") {
    save();
}
else if($query === "delete") {
    delete();
}

function save() {
    $annotations = trim(filter_input(INPUT_POST, "annotations") ?? "");
    $note = new Note();
    $note->setAnnotations($annotations);
    $noteDAO = new NoteDAO();
    $json = $noteDAO->save($note);
    echo json_encode($json);
}

function getList() {
    $noteDAO = new NoteDAO();
    echo json_encode($noteDAO->list());
}

function delete() {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if(!$id || $id < 1) {
        echo json_encode(false);
        return;
    }
    $noteDAO = new NoteDAO();
    echo json_encode($noteDAO->delete($id));
}