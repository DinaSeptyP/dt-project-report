<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('project_notifications')->truncate();
        DB::table('project_comments')->truncate();
        DB::table('projects')->truncate();

        $projects = [
            ['Website Redesign', 'IT', 'in_progress'],
            ['Marketing Campaign Q4', 'Marketing', 'in_progress'],
            ['Mobile App Launch', 'IT', 'released'],
            ['Customer Survey', 'Marketing', 'in_progress'],
            ['Internal ERP Upgrade', 'Operations', 'in_progress'],
            ['Social Media Strategy', 'Marketing', 'released'],
            ['Data Analytics Dashboard', 'R&D', 'released'],
            ['Brand Refresh', 'Marketing', 'in_progress'],
            ['Server Migration', 'IT', 'in_progress'],
            ['Budget Planning', 'Finance', 'released'],
        ];

        foreach ($projects as $index => $proj) {
            $id = DB::table('projects')->insertGetId([
                'created_by' => 1,
                'name' => $proj[0],
                'department' => $proj[1],
                'status' => $proj[2],
                'last_update' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // Insert 2 comments per project (user_id = 1)
            for ($c = 1; $c <= 2; $c++) {
                DB::table('project_comments')->insert([
                    'project_id' => $id,
                    'user_id' => 1,
                    'comment' => "Comment #$c for {$proj[0]}",
                    'is_read' => false,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            // Insert 1 notification per project (user_id = 1)
            DB::table('project_notifications')->insert([
                'project_id' => $id,
                'user_id' => 1,
                'is_read' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
