<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Infrastructure\Api\Category;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Taxonomy\Application\Command\Category\CreateCategory;
use Appto\Taxonomy\Application\Command\Category\CreateCategoryRequest;

/**
 * @Route(
 *     "/categories", name="category_"
 * )
 */
class CreateCategoryController extends BaseController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     *     name="create"
     * )
     *
     * @OA\Post(
     *     path="/categories",
     *     tags={"Taxonomy"},
     *     summary="Create Category",
     *     description="Create Category",
     *     operationId="addCategory",
     *     @OA\RequestBody(
     *          request="Category",
     *          description="Category object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/CategoryView")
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
    public function __invoke(Request $request, CreateCategory $createCategory)
    {
        $body = json_decode((string)$request->getContent());
        $this->ensureValid(
            (array)$body,
            $this->constraint()
        );

        $createCategory(new CreateCategoryRequest(
            $body->id,
            $body->title,
            $body->description ?? null,
            $body->position ?? 0
        ));

        return new Response(null, Response::HTTP_CREATED);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
                'id' => new Assert\Required([new Assert\Uuid(), new Assert\NotBlank()]),
                'title' => new Assert\Required([new Assert\NotBlank(), new Assert\Type(['type' => 'string'])]),
                'description' => new Assert\Optional([new Assert\Type(['type' => 'string'])]),
                'position' => new Assert\Optional(
                    [
                        new Assert\Type(['type' => 'integer']),
                    new Assert\PositiveOrZero()]
                ),
                    ]);
    }
}
