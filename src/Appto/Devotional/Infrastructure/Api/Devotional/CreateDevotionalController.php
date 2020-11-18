<?php
declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\View\Devotional\PassageView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class CreateDevotionalController extends AbstractController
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
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\RequestBody(
     *          request="Devotional",
     *          description="Devotional object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/DevotionalView")
     *      )
     * )
     */
    public function create(Request $request, MessageBusInterface $commandBus)
    {
        $body = json_decode((string)$request->getContent());

        if (
            empty($body->id) || !is_string($body->id)
            || empty($body->title) || !is_string($body->title)
            || empty($body->content) || !is_string($body->title)
            || empty($body->authorId) || !is_string($body->authorId)
            || empty($body->publisherId) || !is_string($body->publisherId)
            || (isset($body->topics) && !is_array($body->topics))
        ){
            throw new \InvalidArgumentException("Invalid request");
        }

        $commandBus->dispatch(new CreateDevotionalCommand(
            $body->id,
            $body->title,
            $body->content,
            $body->bibleReading,
            $body->audioUrl,
            $body->authorId,
            $body->publisherId,
            $body->passage
                ? new PassageView($body->passage->text, $body->passage->reference)
                : null,
            $body->topics
        ));

        return new Response(null, Response::HTTP_CREATED);
    }
}
