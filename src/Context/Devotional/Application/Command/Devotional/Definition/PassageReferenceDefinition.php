<?php

namespace Appto\Devotional\Application\Command\Devotional\Definition;

use OpenApi\Annotations as OA;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="Passage reference",
 *     description="Passage reference",
 *     required={"bookName", "chapterNumber", "verseReference", "versionId"},
 *     @OA\Xml(
 *         name="passageReference"
 *     ),
 *     example={"bookName": "Mateo", "chapterNumber":6, "verseReference":"36", "versionId":"RV1960"}
 * )
 **/
class PassageReferenceDefinition
{
    /**
     * @OA\Property()
     * @var string
     */
    public $bookName;

    /**
     * @OA\Property()
     * @var integer
     */
    public $chapterNumber;

    /**
     * @OA\Property()
     * @var string
     */
    public $verseReference;

    /**
     * @OA\Property()
     * @var string
     */
    public $versionId;

    public function __construct(string $bookName, int $chapterNumber, string $verseReference, string $versionId)
    {
        $this->bookName       = $bookName;
        $this->chapterNumber  = $chapterNumber;
        $this->verseReference = $verseReference;
        $this->versionId      = $versionId;
    }
}
