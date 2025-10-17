<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Member\Groups;
use App\Models\Member\Modules;
use App\Models\Member\UserGroup;
use App\Models\Member\GroupModules;
use App\Models\User;
use App\Helper\Tcl;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = ["Gudang", "User", "Product", "Stock", "Put Away"];
        $roleAdmin = ["Gudang", "User"];
        $roleManager = ["Product", "Stock", "Put Away"];
        $roleViewer = ["Stock"];

        $username = "admin@wms.local";
        $password = Tcl::defaultPassword();

        $user = new User;
        $user->name = "Admin";
        $user->email = $username;
        $user->password = Hash::make($password);
        $user->save();

        foreach ( $modules as $key => $value ){
            $module = new Modules;
            $module->name = $value;
            $module->created_by = 1;
            $module->save();


            if ( in_array($value, $roleAdmin)) {
                $group = Groups::updateOrCreate(
                    ["name" => "Admin"],
                    ["created_by" => 1]
                );

                $groupModule = new GroupModules;
                $groupModule->group_id = $group->id;
                $groupModule->modules_id = $module->id;
                $groupModule->read = true;
                $groupModule->create = true;
                $groupModule->update = true;
                $groupModule->delete = true;
                $groupModule->created_by = 1;
                $groupModule->save();
                
            } else if ( in_array($value, $roleManager)) {
                $group = Groups::updateOrCreate(
                    ["name" => "Manager"],
                    ["created_by" => 1]
                );

                $groupModule = new GroupModules;
                $groupModule->group_id = $group->id;
                $groupModule->modules_id = $module->id;
                $groupModule->read = true;
                $groupModule->create = true;
                $groupModule->update = true;
                $groupModule->delete = true;
                $groupModule->created_by = 1;                
                $groupModule->save();


            } else if ( in_array($value, $roleViewer)) {
                $group = Groups::updateOrCreate(
                    ["name" => "Viewer"],
                    ["created_by" => 1]
                );

                $groupModule = new GroupModules;
                $groupModule->group_id = $group->id;
                $groupModule->modules_id = $module->id;
                $groupModule->read = true;
                $groupModule->create = false;
                $groupModule->update = false;
                $groupModule->delete = false;
                $groupModule->created_by = 1;
                $groupModule->save();
            }

            $userGroup = UserGroup::updateOrCreate(
                ["user_id" => $user->id, "group_id" => $group->id],
                ["created_by" => 1 ]
            );
        }

        echo "Username : admin@wms.local";
        echo "\n";
        echo "Password : ".$password;
    }
}
