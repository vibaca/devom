<?php

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;
use Appto\Devotional\View\Devotional\PassageView;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="CreateDevotionalAddDailyDevotionalView model",
 *     description="CreateDevotionalAddDailyDevotionalView model",
 *     required={"planId", "devotionalId", "day", "title", "content","authorId", "publisherId"},
 *     @OA\Xml(
 *         name="CreateDevotionalAddDailyDevotionalView"
 *     )
 * )
 **/
class CreateDevotionalAddDailyDevotionalView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $planId;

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

    /**
     * @OA\Property()
     * @var string
     */
    public $title;

    /**
     * @OA\Property()
     * @var PassageView
     */
    public $passage;

    /**
     * @OA\Property()
     * @var string
     */
    public $content;

    /**
     * @OA\Property()
     * @var null|string
     */
    public $bibleReading;

    /**
     * @OA\Property()
     * @var null|string
     */
    public $audioUrl;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $authorId;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $publisherId;

    /**
     * @OA\Property(
     *     type="array",
     *      @OA\Items(
     *          type="string",
     *          format="uuid"
     *      ),
     *      description="Topic Ids"
     * )
     * @var string[]
     */
    public $topics;

    /**
     * @OA\Property()
     * @var integer
     */
    public $status;

    public function __construct(
        string $planId,
        string $devotionalId,
        int $day,
        string $title,
        PassageView $passage,
        string $content,
        ?string $bibleReading,
        ?string $audioUrl,
        array $topics,
        int $status,
        string $authorId,
        string $publisherId
    ) {
        $this->planId = $planId;
        $this->devotionalId = $devotionalId;
        $this->day = $day;
        $this->title = $title;
        $this->passage = $passage;
        $this->content = $content;
        $this->bibleReading = $bibleReading;
        $this->audioUrl = $audioUrl;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->topics = $topics;
        $this->status = $status;
    }
}
