<?php

declare(strict_types=1);

class Contact implements \JsonSerializable {

    private int $id;
    private string $name;
    private string $telephone;
    private string $email;
    private string $picture = "no-picture.jpg";

    public function jsonSerialize() : mixed {
        $vars = get_object_vars($this);
        return $vars;
    }

    public function getId() : int {
        return $this->id;
    }

    public function getName() : string {
        return $this->name;
    }

    public function getTelephone() : string {
        return $this->telephone;
    }

    public function getEmail() : string {
        return $this->email;
    }

    public function getPicture() : string {
        return $this->picture;
    }

    public function setId(int $id) : void {
        $this->id = $id;
    }

    public function setName(string $name) : void {
        $this->name = $name;
    }

    public function setTelephone(string $telephone) : void {
        $this->telephone = $telephone;
    }

    public function setEmail(string $email) : void {
        $this->email = $email;
    }

    public function setPicture(string $picture) : void {
        $this->picture = $picture;
    }

}