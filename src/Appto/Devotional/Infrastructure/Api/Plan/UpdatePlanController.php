<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Devotional\Application\Command\Plan\UpdatePlan;
use Appto\Devotional\Application\Command\Plan\CreateYearlyPlanRequest;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplan_"
 * )
 */
class UpdatePlanController extends BaseController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"PUT"},
     *     name="update"
     * )
     *
     * @OA\Put(
     *     path="/yearly-plans/{id}",
     *     tags={"YearlyPlan"},
     *     summary="Update YearlyPlan",
     *     description="Update YearlyPlan",
     *     operationId="UpdateYearlyPlan",
     *     @OA\RequestBody(
     *          request="YearlyPlan",
     *          description="YearlyPlan object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/YearlyPlanView")
     *      ),
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request"
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Resource Not found"
     *     ),
     *     @OA\Response(
     *         response=409,
     *         description="Conflict"
     *     )
     * )
     */
    public function __invoke(Request $request, string $id, UpdatePlan $updatePlan)
    {
        $body = json_decode((string)$request->getContent());
        $this->ensureValid(
            array_merge((array)$body, ['id' => $id]),
            $this->constraint()
        );

        $updatePlan(new CreateYearlyPlanRequest(
            $body->id,
            $body->title,
            $body->description,
            $body->authorId,
            $body->publisherId,
            $body->topicId,
            $body->coverPhotoUrl
        ));

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection(
            [
                'id' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'title' => new Assert\Required([new Assert\NotBlank(), new Assert\Type(['type' => 'string'])]),
                'description' => new Assert\Required([new Assert\Type(['type' => 'string'])]),
                'authorId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'publisherId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'topicId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'coverPhotoUrl' => new Assert\Optional([new Assert\Url(), new Assert\Type(['type' => 'string'])]),
            ]
        );
    }
}
