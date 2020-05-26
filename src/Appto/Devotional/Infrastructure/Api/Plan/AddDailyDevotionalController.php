<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Plan\AddDailyDevotionalCommand;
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
class AddDailyDevotionalController extends AbstractController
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
     *     tags={"DailyDevotional"},
     *     summary="Add DailyDevotional to YearlyPlan",
     *     description="Add DailyDevotional to YearlyPlan",
     *     operationId="AddDailyDevotional",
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
     *          request="AddDailyDevotional",
     *          description="AddDailyDevotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/AddDailyDevotionalView")
     *      )
     * )
     */
    public function add(Request $request, MessageBusInterface $commandBus, string $id)
    {
        $body = json_decode((string)$request->getContent());

        $commandBus->dispatch(new AddDailyDevotionalCommand(
            $id,
            $body->devotionalId,
            $body->day
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}