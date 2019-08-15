<?php

namespace Appto\Devotional\Domain\Publisher;

class Author
{
    private $id;
    private $personalInformation;

    public function __construct(AuthorId $id, Personalnformation $personalInformation)
    {
        $this->id = $id;
        $this->personalInformation = $personalInformation;
    }

    public function id() : AuthorId
    {
        return $this->id;
    }

    public function personalInformation() : Personalnformation
    {
        return $this->personalInformation;
    }
}
