<?php

namespace Appto\Devotional\Application\Command\Devotional\Definition;

use OpenApi\Annotations as OA;

/**
 * @OA\Definition()
 */
class PassageDefinition
{
    /**
     * @var PassageReferenceDefinition
     */
    public $reference;
    /**
     * @var string
     */
    public $text;

    public function __construct(PassageReferenceDefinition $reference, string $text)
    {
        $this->reference = $reference;
        $this->text      = $text;
    }
}
