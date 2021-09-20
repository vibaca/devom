<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Devotional\Application\Command\Plan\AddDailyDevotional;
use Appto\Devotional\Application\Command\Plan\AddDailyDevotionalRequest;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplans_"
 * )
 */
class AddDailyDevotionalController extends BaseController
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
     *     tags={"YearlyPlan"},
     *     summary="Add DailyDevotional to YearlyPlan",
     *     description="Add DailyDevotional to YearlyPlan",
     *     operationId="AddDailyDevotional",
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of Plan",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *     ),
     *     @OA\RequestBody(
     *          request="AddDailyDevotionalRequest",
     *          description="AddDailyDevotional request",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/AddDailyDevotionalRequest")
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
    public function __invoke(Request $request, string $id, AddDailyDevotional $addDailyDevotional)
    {
        $body = json_decode((string)$request->getContent(), true);
        $this->ensureValid(
            array_merge($body, ['id' => $id]),
            $this->constraint()
        );

        $addDailyDevotional(new AddDailyDevotionalRequest(
            $id,
            $body['devotionalId'],
            isset($body['day']) ? $body['day'] : null
        ));

        return new JsonResponse(null, Response::HTTP_CREATED);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
            'id' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
            'devotionalId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
            'day' => new Assert\Optional([new Assert\NotNull(), new Assert\Type(['type' => 'integer']),
                                             new Assert\Positive()]),
                                     ]);
    }
}
