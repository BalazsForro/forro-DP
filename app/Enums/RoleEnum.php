<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'Admin';
    case USER = 'User';

    public function getMiddleware(): string
    {
        return "role:$this->value";
    }
}
