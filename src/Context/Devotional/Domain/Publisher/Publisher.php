<?php

namespace Appto\Devotional\Domain\Publisher;

class Publisher
{
    private $id;
    private $personalInformation;

    public function __construct(PublisherId $id, Personalnformation $personalInformation)
    {
        $this->id = $id;
        $this->personalInformation = $personalInformation;
    }

    public function id() : PublisherId
    {
        return $this->id;
    }

    public function personalInformation() : Personalnformation
    {
        return $this->personalInformation;
    }
}
