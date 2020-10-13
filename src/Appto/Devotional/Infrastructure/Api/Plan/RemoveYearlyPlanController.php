<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Appto\Devotional\Application\Command\Plan\RemoveYearlyPlanCommand;
use Appto\Devotional\Application\Query\Plan\GetYearlyPlanDevotionalsQuery;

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
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Bad Request - You cannot delete a plan with devotionals"
     *     )
     * )
     */
    public function remove(Request $request, MessageBusInterface $commandBus, QueryBus $queryBus, string $id)
    {
        $yearlyPlans = $queryBus->query(new GetYearlyPlanDevotionalsQuery($id));

        if($yearlyPlans) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }

        $commandBus->dispatch(new RemoveYearlyPlanCommand(
            $id
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}