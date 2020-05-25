<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Plan\addDailyDevotionalCommand;
use Appto\Devotional\View\Devotional\PassageView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplans_"
 * )
 */
class CreateDevotionalAddDailyDevotionalForYearlyPlanController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}/devotionals",
     *     methods={"POST"},
     *     name="add"
     * )
     *
     * @OA\Post(
     *     path="/yearly-plans/{id}/devotionals",
     *     tags={"CreateDevotionalAddDailyDevotional"},
     *     summary="Create devotional Add DailyDevotional to YearlyPlan",
     *     description="Create devotional Add DailyDevotional to YearlyPlan",
     *     operationId="CreateDevotionalAddDailyDevotional",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of Plan",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *      ),
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\RequestBody(
     *          request="CreateDevotionalAddDailyDevotional",
     *          description="CreateDevotionalAddDailyDevotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/CreateDevotionalAddDailyDevotionalView")
     *      )
     * )
     */
    public function add(Request $request, MessageBusInterface $commandBus, string $id)
    {
        $body = json_decode((string)$request->getContent());

        $commandBus->dispatch(new CreateDevotionalCommand(
            $body->devotionalId,
            $body->title,
            $body->content,
            $body->bibleReading,
            $body->audioUrl,
            $body->authorId,
            $body->publisherId,
            $body->passage
                ? new PassageView($body->passage->text, $body->passage->reference)
                : null,
            $body->topics
        ));

        $commandBus->dispatch(new addDailyDevotionalCommand(
            $id,
            $body->devotionalId,
            $body->day
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}