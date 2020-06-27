<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Plan\RemoveDailyDevotionalCommand;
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
class RemoveDailyDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}/devotionals/{devotionalId}",
     *     methods={"DELETE"},
     *     name="RemoveDailyDevotional"
     * )
     *
     * @OA\Delete(
     *     path="/yearly-plans/{id}/devotionals/{devotionalId}",
     *     tags={"YearlyPlan"},
     *     summary="Remove DailyDevotional from YearlyPlan",
     *     description="Remove DailyDevotional from YearlyPlan",
     *     operationId="RemoveDailyDevotional",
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
     *      @OA\Parameter(
     *          name="devotionalId",
     *          in="path",
     *          description="DailyDevotional to delete",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *      ),
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     )
     * )
     */
    public function removeDailyDevotional(Request $request, MessageBusInterface $commandBus, string $id, string $devotionalId)
    {
        $commandBus->dispatch(new RemoveDailyDevotionalCommand(
            $id,
            $devotionalId
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}