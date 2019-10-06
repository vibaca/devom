<?php

/**
 * @license Apache 2.0
 */

/**
 * @OA\Info(
 *     description="This is an appto server.  You can find
out more about Devotionals at
[http://appto.eu](http://appto.eu)",
 *     version="1.0.0",
 *     title="Appto Devotional",
 *     termsOfService="http://appto.eu/terms/",
 *     @OA\Contact(
 *         email="devteam@appto.eu"
 *     ),
 *     @OA\License(
 *         name="Apache 2.0",
 *         url="http://www.apache.org/licenses/LICENSE-2.0.html"
 *     )
 * )
 */
/**
 * @OA\Tag(
 *     name="devotional",
 *     description="Everything about Devotionals",
 *     @OA\ExternalDocumentation(
 *         description="Find out more",
 *         url="http://appto.eu/devotionals"
 *     )
 * )
 * @OA\Tag(
 *     name="topic",
 *     description="Access to Devotional topics",
 * )
 * @OA\Tag(
 *     name="author",
 *     description="Operations about devotional authors",
 *     @OA\ExternalDocumentation(
 *         description="Find out more about author",
 *         url="http://appto.eu/authors"
 *     )
 * )
 * @OA\Server(
 *      url="{schema}://localhost:8030/api/v1",
 *      description="Appto Devotional API Mocking",
 *      @OA\ServerVariable(
 *          serverVariable="schema",
 *          enum={"https", "http"},
 *          default="http"
 *      )
 * )
 *
 * @OA\ExternalDocumentation(
 *     description="Find out more about Devotionals",
 *     url="http://appto.eu"
 * )
 */
