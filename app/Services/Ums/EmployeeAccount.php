<?php

namespace App\Services\Ums;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class EmployeeAccount
{
    public static function find(string $code, bool $forUpdate = false): ?User
    {
        if (mb_strlen($code) > 12) {
            throw new HttpException(422, 'Employee code must not exceed 12 characters.');
        }

        $query = User::where('employee_id', $code);

        if ($forUpdate) {
            // A row lock alone cannot serialize two requests creating the same employee.
            if (DB::getDriverName() === 'pgsql') {
                DB::select('select pg_advisory_xact_lock(?, hashtext(?))', [301, $code]);
            }
            $query->lockForUpdate();
        }

        $users = $query->limit(2)->get();
        if ($users->count() > 1) {
            throw new HttpException(409, 'Duplicate employee accounts found.');
        }

        return $users->first();
    }
}
