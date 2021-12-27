<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Plan\PublishPlan;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Appto\Devotional\Application\Command\Plan\PublishPlanRequest;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplans_"
 * )
 */
class PublishPlanController
{
    /**
     * @Route(
     *     "/{id}/publish",
     *     methods={"POST"},
     *     name="publish"
     * )
     *
     * @OA\Post(
     *     path="/yearly-plans/{id}/publish",
     *     tags={"YearlyPlan"},
     *     summary="Publish Plan",
     *     description="Publish Plan",
     *     operationId="PublishPlan",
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
     *          response=201,
     *          description="Success"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Bad Request"
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Not Found"
     *     ),
     *     @OA\Response(
     *          response=409,
     *          description="Conflict"
     *     )
     * )
     */
    public function __invoke(string $id, PublishPlan $publishPlan)
    {
        $publishPlan(new PublishPlanRequest($id));

        return new JsonResponse(null, Response::HTTP_CREATED);
    }
}
