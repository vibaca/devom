<?php

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;
use Appto\Devotional\View\Devotional\PassageView;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="DailyDevotional model",
 *     description="DailyDevotional model",
 *     required={"devotionalId", "day"},
 *     @OA\Xml(
 *         name="AddDailyDevotionalView"
 *     )
 * )
 **/
class AddDailyDevotionalView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $devotionalId;

    /**
     * @OA\Property()
     * @var integer
     */
    public $day;




    public function __construct(
        string $devotionalId,
        int $day

    ) {
        $this->devotionalId = $devotionalId;
        $this->day = $day;
    }
}
