<?php

namespace Appto\Common\Infrastructure\Symfony\Security\User;

use Auth0\JWTAuthBundle\Security\Guard\JwtGuardAuthenticator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\User;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class GuardAuthenticator extends JwtGuardAuthenticator
{
    public function supports(Request $request): bool
    {
        return $this->isJWTAuthorization($request) || $this->isPublicRequest($request);
    }

    public function getCredentials(Request $request)
    {
        if ($this->isPublicRequest($request)) {
            return [
                'jwt' => 'public',
            ];
        }

        return parent::getCredentials($request);
    }

    public function getUser($credentials, UserProviderInterface $userProvider)
    {
        if ($credentials['jwt'] == 'public') {
            return new User('unknown', null, ['ROLE_GUEST']);
        }

        return parent::getUser($credentials, $userProvider);
    }

    public function checkCredentials($credentials, UserInterface $user)
    {
        if ($credentials['jwt'] == 'public') {
            return true;
        }

        return parent::checkCredentials($credentials, $user);
    }

    private function isJWTAuthorization(Request $request): bool
    {
        return $request->headers->has('Authorization') &&
            strpos($request->headers->get('Authorization'), 'Bearer') === 0;
    }

    private function isPublicRequest(Request $request): bool
    {
        return !$request->headers->has('Authorization') &&
            $request->isMethod(Request::METHOD_GET);
    }

    public function start(Request $request, AuthenticationException $authException = null)
    {
        $responseBody = [
            'message' => 'No authorization token was found',
        ];

        return new JsonResponse($responseBody, JsonResponse::HTTP_UNAUTHORIZED);
    }
}
