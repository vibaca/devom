<?php

namespace Appto\Shared\View;

interface ViewAssembler
{
    public function assemble($object): View;
}
