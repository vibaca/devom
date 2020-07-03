<?php

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Appto\Devotional\Application\Command\Devotional\RemoveDevotionalCommand;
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
     *     )
     * )
     */
    public function remove(Request $request, MessageBusInterface $commandBus, QueryBus $queryBus, string $id)
    {
        $dailyDevotional = $queryBus->query(new GetYearlyPlansByDevotionalIdQuery($id));

        if($dailyDevotional) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }
        else {
            $commandBus->dispatch(new RemoveDevotionalCommand(
                $id
            ));

            return new JsonResponse(null, Response::HTTP_OK);
        }
    }
}
