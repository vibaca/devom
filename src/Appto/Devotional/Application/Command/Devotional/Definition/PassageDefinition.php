<?php

namespace Appto\Devotional\Application\Command\Devotional\Definition;

use OpenApi\Annotations as OA;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     description="Devotional passage",
 *     title="Devotional passage",
 *     required={"text", "reference"},
 *     @OA\Xml(
 *         name="passage"
 *     )
 * )
 **/
class PassageDefinition
{
    /**
     * @OA\Property()
     * @var PassageReferenceDefinition
     */
    public $reference;
    /**
     * @OA\Property()
     * @var string
     */
    public $text;

    public function __construct(PassageReferenceDefinition $reference, string $text)
    {
        $this->reference = $reference;
        $this->text      = $text;
    }
}
