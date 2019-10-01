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
 *         name="Devotional"
 *     )
 * )
 **/
class PassageReferenceDefinition
{
    /**
     * @var string
     */
    public $bookName;
    /**
     * @var integer
     */
    public $chapterNumber;
    /**
     * @var string
     */
    public $verseReference;
    /**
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
