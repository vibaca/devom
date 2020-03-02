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
     * @var string
     */
    public $text;

    /**
     * @OA\Property()
     * @var string
     */
    public $reference;

    public function __construct(string $text, string $reference)
    {
        $this->text      = $text;
        $this->reference = $reference;
    }
}
