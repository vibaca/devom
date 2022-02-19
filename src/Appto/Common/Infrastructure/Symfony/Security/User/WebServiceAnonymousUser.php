<?php

namespace Appto\Common\Infrastructure\Symfony\Security\User;

class WebServiceAnonymousUser extends WebServiceUser
{

    public function __construct()
    {
        parent::__construct(null, ['IS_AUTHENTICATED_ANONYMOUSLY']);
    }

    public function getUsername()
    {
        return 'unknown';
    }
}
