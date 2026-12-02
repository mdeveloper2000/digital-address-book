<?php

header("Content-Type: application/json");

require_once("../dao/ContactDAO.php");
require_once("../models/Contact.php");

const ALLOWED_IMAGES = ["image/jpeg" => "jpg", "image/png" => "png"];
const PICTURE_MAX_SIZE = 1024 * 1024;

$query = filter_input(INPUT_POST, "query");

if($query === "list") {
    getList();
}
else if($query === "save") {
    save();
}
else if($query === "update") {
    update();
}
else if($query === "delete") {
    deleteContact();
}

function getList() {
    $quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);
    $searchInput = trim(filter_input(INPUT_POST, "searchInput") ?? "");
    $quantity = ($quantity !== false && $quantity !== null && $quantity >= 1 && $quantity <= 50) ? $quantity : 10;
    $contactDAO = new ContactDAO();
    echo json_encode($contactDAO->list($quantity, $searchInput));
}

function save() {
    $name = trim(filter_input(INPUT_POST, "name") ?? "");
    $telephone = trim(filter_input(INPUT_POST, "telephone") ?? "");
    $email = trim(filter_input(INPUT_POST, "email") ?? "");
    $email = filter_var($email, FILTER_VALIDATE_EMAIL) ?: "";
    $contact = new Contact();
    $contact->setPicture("no-picture.jpg");
    if(isset($_FILES["picture"]) && $_FILES["picture"]["error"] === UPLOAD_ERR_OK && $_FILES["picture"]["size"] > 0 && $_FILES["picture"]["size"] <= PICTURE_MAX_SIZE) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES["picture"]["tmp_name"]);
        if(isset(ALLOWED_IMAGES[$mime])) {
            $newname = bin2hex(random_bytes(16)) . "." . ALLOWED_IMAGES[$mime];
            $destination = "../pictures/" . $newname;
            if(move_uploaded_file($_FILES["picture"]["tmp_name"], $destination)) {
                $picture = $newname;
                $contact->setPicture($picture);
            }
        }
    }
    $contact->setName(mb_strtoupper($name, "UTF-8"));
    $contact->setTelephone($telephone);
    $contact->setEmail(mb_strtolower($email, "UTF-8"));
    $contactDAO = new ContactDAO();
    $json = $contactDAO->save($contact);
    echo json_encode($json);
}


function update() {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $name = trim(filter_input(INPUT_POST, "name") ?? "");
    $telephone = trim(filter_input(INPUT_POST, "telephone") ?? "");
    $email = trim(filter_input(INPUT_POST, "email") ?? "");
    $email = filter_var($email, FILTER_VALIDATE_EMAIL) ?: "";
    if(!$id || $id < 1) {
        echo json_encode(false);
        return;
    }
    $contact = new Contact();
    $contactDAO = new ContactDAO();
    $oldPicture = $contactDAO->getPictureById($id);
    if($oldPicture === "") {
        echo json_encode(false);
        return;
    }
    $newPictureUploaded = false;
    if(isset($_FILES["picture"]) && $_FILES["picture"]["error"] === UPLOAD_ERR_OK && $_FILES["picture"]["size"] > 0 && $_FILES["picture"]["size"] <= PICTURE_MAX_SIZE) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES["picture"]["tmp_name"]);
        if(isset(ALLOWED_IMAGES[$mime])) {
            $newname = bin2hex(random_bytes(16)) . "." . ALLOWED_IMAGES[$mime];
            $destination = "../pictures/" . $newname;
            if(move_uploaded_file($_FILES["picture"]["tmp_name"], $destination)) {
                $contact->setPicture($newname);
                $newPictureUploaded = true;
            }
        }
    }
    if(!$newPictureUploaded) {
        $contact->setPicture($oldPicture);
    }
    $contact->setId($id);
    $contact->setName(mb_strtoupper($name, "UTF-8"));
    $contact->setTelephone($telephone);
    $contact->setEmail(mb_strtolower($email, "UTF-8"));
    $json = $contactDAO->update($contact);
    if($newPictureUploaded) {
        if($json) {
            deletePicture($oldPicture);
        }
        else {
            deletePicture($contact->getPicture());
        }
    }
    echo json_encode($json);
}

function deleteContact() {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $picture = filter_input(INPUT_POST, "picture");
    if(!$id || $id < 1 || !$picture) {
        echo json_encode(false);
        return;
    }
    $contactDAO = new ContactDAO();
    if($contactDAO->getPictureById($id) === $picture && $contactDAO->delete($id)) {
        deletePicture($picture);
        echo json_encode(true);
    }
    else {
        echo json_encode(false);
    }
}

function deletePicture($picture) {
    if($picture !== "" && $picture !== "no-picture.jpg" && is_file("../pictures/" . $picture)) {
        unlink("../pictures/" . $picture);
    }
}