<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalRequest;
use Appto\Devotional\View\Devotional\PassageView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use OpenApi\Annotations as OA;
use Appto\Devotional\Application\Command\Devotional\UpdateDevotional;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class UpdateDevotionalController extends BaseController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"PUT"},
     *     name="update_devotional"
     * )
     *
     * @OA\Put(
     *     path="/devotionals/{id}",
     *     tags={"Devotional"},
     *     summary="Update Devotional",
     *     description="Update devotional",
     *     operationId="updateDevotional",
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
     *          request="Devotional",
     *          description="Devotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/DevotionalView")
     *      ),
     *     @OA\Response(
     *          response=204,
     *          description="Success - No Content"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Bad request"
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Resource Not found"
     *     ),
     *     @OA\Response(
     *          response=409,
     *          description="Conflict"
     *     )
     * )
     */
    public function __invoke(Request $request, string $id, UpdateDevotional $updateDevotional)
    {
        $body = json_decode((string)$request->getContent());
        $this->ensureValid(
            array_merge((array)$body, ['id' => $id]),
            $this->constraint()
        );

        $updateDevotional(new CreateDevotionalRequest(
            $id,
            $body->title,
            $body->content,
            $body->bibleReading ?? null,
            $body->audioUrl ?? null,
            $body->authorId,
            $body->publisherId,
            new PassageView($body->passage->text, $body->passage->reference),
            $body->topics ??  null,
            $body->createdAt ?? null,
            $body->updatedAt ?? null
        ));

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection(
            [
                'id' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'title' => new Assert\Required([new Assert\NotBlank(), new Assert\Type(['type' => 'string'])]),
                'content' => new Assert\Required([new Assert\NotBlank(), new Assert\Type(['type' => 'string'])]),
                'bibleReading' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
                'audioUrl' => new Assert\Optional([new Assert\Url(), new Assert\Type(['type' => 'string'])]),
                'passage' => new Assert\Required([new Assert\Type(['type' => 'object'])]),
                'authorId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'publisherId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'topics' => new Assert\Optional([new Assert\Type(['type' => 'array'])]),
                'createdAt' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
                'updatedAt' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
            ]
        );
    }
}
