<?php

namespace App\Services\Ums;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Pro1\UmsIntegration\Contracts\UserLifecycle;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProductInformationUserLifecycle implements UserLifecycle
{
    private const ENABLED = 3;

    public function activate(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $code = $data['emp_code'];
            $user = EmployeeAccount::find($code, forUpdate: true);
            $created = $user === null;

            if ($created && empty($data['employee'])) {
                throw new HttpException(422, 'Employee information is required for a new user.');
            }

            $roleId = $this->enabledIds(Role::query(), 'name', [$data['role_name']], 'Role')[0];
            $branches = $this->enabledIds(Branch::query(), 'branch_code', $data['branch_shortcodes'], 'Branch');
            $categories = isset($data['categories'])
                ? $this->enabledIds(Category::query(), 'name', $data['categories'], 'Category')
                : null;

            if ($created) {
                $user = new User;
                $user->employee_id = $code;
                $user->password = Hash::make($code);
            }

            if (isset($data['employee'])) {
                $employee = $data['employee'];
                $user->name = $employee['name'];
                $user->department_id = $this->enabledIds(
                    Department::query(), 'name', [$employee['department']], 'Department'
                )[0];
            }

            $user->branch_id = $branches[0];
            $user->status_id = User::STATUS_ACTIVE;
            $user->save();
            $user->roles()->sync([$roleId]);
            $user->branches()->sync($branches);
            if ($categories !== null) {
                $user->categories()->sync($categories);
            }

            return ['created' => $created, 'emp_code' => $code, 'status' => 1];
        });
    }

    public function deactivate(string $empCode): array
    {
        return DB::transaction(function () use ($empCode) {
            $user = EmployeeAccount::find($empCode, forUpdate: true);
            if (! $user) {
                throw new HttpException(404, 'User not found.');
            }

            $alreadyInactive = $user->status_id === User::STATUS_INACTIVE;
            if (! $alreadyInactive) {
                $user->status_id = User::STATUS_INACTIVE;
                $user->setRememberToken(null);
                $user->save();
            }

            return ['already_inactive' => $alreadyInactive, 'emp_code' => $empCode, 'status' => 0];
        });
    }

    private function enabledIds(Builder $query, string $column, array $values, string $label): array
    {
        $matches = $query->where('status_id', self::ENABLED)
            ->whereIn($column, $values)
            ->get(['id', $column])
            ->groupBy($column);

        // Keep request order even when the database returns branches in another order.
        $ids = [];
        foreach ($values as $value) {
            $rows = $matches->get($value);
            if (! $rows) {
                throw new HttpException(422, "{$label} not found or disabled: {$value}");
            }
            if ($rows->count() > 1) {
                throw new HttpException(409, "Duplicate {$label} mapping: {$value}");
            }
            $ids[] = $rows->first()->id;
        }

        return $ids;
    }
}
