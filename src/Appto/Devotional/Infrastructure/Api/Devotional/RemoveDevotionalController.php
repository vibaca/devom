<?php

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Appto\Devotional\Application\Command\Devotional\RemoveDevotionalCommand;
use Appto\Devotional\Application\Query\Plan\ListYearlyPlanQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Appto\Devotional\Application\Query\Plan\GetYearlyPlansByDevotionalIdQuery;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class RemoveDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"DELETE"},
     *     name="RemoveDevotional"
     * )
     *
     * @OA\Delete(
     *     path="/devotionals/{id}",
     *     tags={"Devotional"},
     *     summary="Remove Devotional",
     *     description="Remove Devotional",
     *     operationId="RemoveDevotional",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of Devotional",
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
     *          description="Bad Request - You cannot delete a devotional used in a plan"
     *     )
     * )
     */
    public function remove(Request $request, MessageBusInterface $commandBus, QueryBus $queryBus, string $id)
    {
        $yearlyPlans = $queryBus->query(new ListYearlyPlanQuery($id));

        if($yearlyPlans) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }

        $commandBus->dispatch(new RemoveDevotionalCommand(
            $id
        ));

        return new JsonResponse(null, Response::HTTP_OK);

    }
}
