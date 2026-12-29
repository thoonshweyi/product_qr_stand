<?php

namespace App\Services\Ums;

use App\Models\User;
use Pro1\UmsIntegration\Contracts\UserAccessChecker;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProductInformationUserAccessChecker implements UserAccessChecker
{
    public function checkAccess(string $empCode): array
    {
        $user = EmployeeAccount::find($empCode);
        $status = $user === null ? 'not_found' : match ($user->status_id) {
            User::STATUS_ACTIVE => 'active',
            User::STATUS_INACTIVE => 'inactive',
            default => throw new HttpException(409, 'Unexpected account status.'),
        };

        return [
            'emp_code' => $empCode,
            'account_status' => $status,
            'has_access' => $status === 'active',
        ];
    }
}
