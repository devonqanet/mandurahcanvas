<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\PermissionRole;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $admin = Role::create(['name' => 'admin']);
        $driver = Role::create(['name' => 'driver']);
        $customer = Role::create(['name' => 'customer']);

        // Create Permissions
        $createPost = Permission::create(['name' => 'create-post']);
        $viewPost = Permission::create(['name' => 'view-post']);
        $editPost = Permission::create(['name' => 'edit-post']);
        $deletePost = Permission::create(['name' => 'delete-post']);

        // Assign Permissions to Roles
        $admin->permissions()->attach([$createPost->id, $viewPost, $editPost->id, $deletePost->id]);
        $driver->permissions()->attach([$createPost->id, $viewPost, $editPost->id, $deletePost->id]);
        $customer->permissions()->attach([$viewPost->id]);
    }
}
