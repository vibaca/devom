<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Appto\Devotional\Application\Command\Plan\RemoveYearlyPlanCommand;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplans_"
 * )
 */
class RemoveYearlyPlanController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"DELETE"},
     *     name="RemoveYearlyPlan"
     * )
     *
     * @OA\Delete(
     *     path="/yearly-plans/{id}",
     *     tags={"YearlyPlan"},
     *     summary="Remove YearlyPlan",
     *     description="Remove YearlyPlan",
     *     operationId="RemoveYearlyPlan",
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
     *          response=204,
     *          description="No Content"
     *     )
     * )
     */
    public function remove(Request $request, MessageBusInterface $commandBus, string $id)
    {
        $commandBus->dispatch(new RemoveYearlyPlanCommand(
            $id
        ));

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

}