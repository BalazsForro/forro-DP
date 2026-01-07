<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (RoleEnum::cases() as $case) {
            $role = Role::create(['name' => $case->value]);

            if ($case == RoleEnum::ADMIN) {
                $role->givePermissionTo(Permission::all());
            }
        }


    }
}
