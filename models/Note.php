<?php

declare(strict_types=1);

class Note implements \JsonSerializable {

    private int $id;
    private string $annotations;

    public function jsonSerialize() : mixed {
        $vars = get_object_vars($this);
        return $vars;
    }

    public function getId() : int {
        return $this->id;
    }

    public function getAnnotations() : string {
        return $this->annotations;
    }

    public function setId(int $id) : void {
        $this->id = $id;
    }

    public function setAnnotations(string $annotations) : void {
        $this->annotations = $annotations;
    }

}