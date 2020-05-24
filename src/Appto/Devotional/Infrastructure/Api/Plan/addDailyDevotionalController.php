<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Plan\addDailyDevotionalCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/daily-devotionals", name="dailydevotionals_"
 * )
 */
class addDailyDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     *     name="add"
     * )
     *
     * @OA\Post(
     *     path="/daily-devotionals",
     *     tags={"DailyDevotional"},
     *     summary="Add dailyDevotional to yearlyPlan",
     *     description="Add dailyDevotional",
     *     operationId="AddDailyDevotional",
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\RequestBody(
     *          request="dailyDevotional",
     *          description="DailyDevotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/DailyDevotionalView")
     *      )
     * )
     */
    public function add(Request $request, MessageBusInterface $commandBus)
    {
        $body = json_decode((string)$request->getContent());
        $commandBus->dispatch(new addDailyDevotionalCommand(
            $body->planId,
            $body->devotionalId,
            $body->day
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}