<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Shared\View\View;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="PassageView model",
 *     description="PassageView model",
 *     @OA\Xml(
 *         name="PassageView"
 *     )
 * )
 **/
class PassageView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $text;

    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $reference;

    public function __construct(
        string $text,
        string $reference
    ) {
        $this->text = $text;
        $this->reference = $reference;
    }

}
