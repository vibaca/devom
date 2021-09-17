<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use OpenApi\Annotations as OA;
use Appto\Devotional\Application\Command\Devotional\AddTopic;
use Appto\Devotional\Application\Command\Devotional\AddTopicRequest;
use Appto\Devotional\View\Devotional\PassageView;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class AddTopicController extends BaseController
{
    /**
     * @Route(
     *     "/{id}/topics/add",
     *     methods={"POST"},
     *     name="add_topic"
     * )
     *
     * @OA\Post(
     *     path="/devotionals/{id}/topics/add",
     *     tags={"Devotional"},
     *     summary="Add Topic",
     *     description="Add devotional topic",
     *     operationId="addTopic",
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of Devotional",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *     ),
     *     @OA\RequestBody(
     *          request="AddTopicRequest",
     *          description="AddTopic request",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/AddTopicRequest")
     *      ),
     *     @OA\Response(
     *          response=201,
     *          description="Created"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Bad request"
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Resource Not found"
     *     )
     * )
     */
    public function __invoke(Request $request, string $id, AddTopic $addTopic)
    {
        $body = json_decode((string)$request->getContent());

        $this->ensureValid(
            [
                'id' => $id,
                'devotionalId' => $body->devotionalId,
                'topicId' => $body->topicId
            ],
            $this->constraint()
        );

        $addTopic(new AddTopicRequest($body->devotionalId, $body->topicId));

        return new Response(null, Response::HTTP_CREATED);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
            'id' => new Assert\Required([new Assert\Uuid(), new Assert\NotNull()]),
            'devotionalId' => new Assert\Required([new Assert\Uuid(), new Assert\NotNull()]),
            'topicId' => new Assert\Required([new Assert\Uuid(), new Assert\NotNull()]),
        ]);
    }
}
