<?php

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
use Appto\Devotional\Application\Command\Devotional\Definition\PassageReferenceDefinition;
use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 *
 * @OA\Info(title="Devotional API", version="1.0.0")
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
     *     path="/",
     *     tags={"devotional"},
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
     *          @OA\JsonContent(ref="#/components/schemas/DevotionalDefinition"),
     *          @OA\MediaType(
     *              mediaType="application/xml",
     *              @OA\Schema(ref="#/components/schemas/DevotionalDefinition")
     *          )
     *      )
     * )
     */
    public function create(Request $request, MessageBusInterface $commandBus)
    {
        $body = json_decode($request->getContent());
        $commandBus->dispatch(new CreateDevotionalCommand(
            $body->devotionalId,
            $body->title,
            $body->content,
            $body->authorId,
            $body->publisherId,
            $body->passage
                ? new PassageDefinition(
                new PassageReferenceDefinition(
                    $body->passage->bookName,
                    $body->passage->chapterNumber,
                    $body->passage->verseReference,
                    $body->passage->versionId
                ),
                $body->passage->text
            )
                : null,
            $body->topics
                ? array_map(function (\stdClass $topic) {
                return new TopicDefinition($topic->topicId, $topic->title);
            }, $body->topics)
                : null
        ));

//        return new JsonResponse(null, Response::HTTP_OK);
        return new Response(null, Response::HTTP_OK);
    }
}
