<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Infrastructure\Api\Category;

use Appto\Taxonomy\Application\Command\Category\UpdateCategory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Taxonomy\Application\Command\Category\CreateCategoryRequest;

/**
 * @Route(
 *     "/categories", name="category_"
 * )
 */
class UpdateCategoryController extends BaseController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"PUT"},
     *     name="update"
     * )
     *
     * @OA\Put(
     *     path="/categories/{id}",
     *     tags={"Taxonomy"},
     *     summary="Update Category",
     *     description="Update Category",
     *     operationId="updateCategory",
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of Category",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *     ),
     *     @OA\RequestBody(
     *          request="Category",
     *          description="Category object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/CategoryView")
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
    public function __invoke(Request $request, string $id, UpdateCategory $updateCategory)
    {
        $body = json_decode((string)$request->getContent());
        $this->ensureValid(
            array_merge((array)$body, ['id' => $id]),
            $this->constraint()
        );

        $updateCategory(new CreateCategoryRequest(
            $body->id,
            $body->title,
            $body->description ?? null,
            $body->position ?? 0
        ));

        return new Response(null, Response::HTTP_NO_CONTENT);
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
