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
 *         name="Devotional"
 *     )
 * )
 **/
class PassageDefinition
{
    /**
     * @OA\Property(
     *     title="Passage Reference",
     *     description="Passage Reference",
     * )
     *
     * @var PassageReferenceDefinition
     */
    public $reference;
    /**
     * @OA\Property(
     *     title="Passage text",
     *     description="Passage text"
     * )
     *
     * @var string
     */
    public $text;

    public function __construct(PassageReferenceDefinition $reference, string $text)
    {
        $this->reference = $reference;
        $this->text      = $text;
    }
}
