<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Devotional\Application\Command\Devotional\CreateDevotional;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalRequest;
use Appto\Devotional\View\Devotional\PassageView;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class CreateDevotionalController extends BaseController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     *     name="create"
     * )
     *
     * @OA\Post(
     *     path="/devotionals",
     *     tags={"Devotional"},
     *     summary="Create Devotional",
     *     description="Create devotional",
     *     operationId="addDevotional",
     *     @OA\RequestBody(
     *          request="Devotional",
     *          description="Devotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/DevotionalView")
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
     *          response=409,
     *          description="Conflict"
     *     )
     * )
     */
    public function __invoke(Request $request, CreateDevotional $createDevotional)
    {
        $body = json_decode((string)$request->getContent());
        $this->ensureValid(
            (array)$body,
            $this->constraint()
        );

        $createDevotional(new CreateDevotionalRequest(
            $body->id,
            $body->title,
            $body->content,
            $body->bibleReading ?? null,
            $body->audioUrl ?? null,
            $body->authorId,
            $body->publisherId,
            isset($body->passage)
                ? new PassageView($body->passage->text, $body->passage->reference)
                : null,
            $body->topics ??  null,
            $body->createdAt ?? null,
            $body->updatedAt ?? null
        ));

        return new Response(null, Response::HTTP_CREATED);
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
                'passage' => new Assert\Optional([new Assert\Type(['type' => 'object'])]),
                'authorId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'publisherId' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'topics' => new Assert\Optional([new Assert\Type(['type' => 'array'])]),
                'createdAt' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
                'updatedAt' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
            ]
        );
    }
}
