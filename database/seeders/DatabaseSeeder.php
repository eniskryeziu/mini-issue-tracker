<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (config('demo_users') as $demo) {
            User::factory()->create([
                'name' => $demo['name'],
                'email' => $demo['email'],
                'password' => bcrypt($demo['password']),
            ]);
        }
        User::factory(5)->create();

        Project::factory(2)->create(['user_id' => 1]);
        Project::factory(2)->create(['user_id' => 2]);

        Project::all()->each(function ($project) {
            $issues = Issue::factory(5)->create(['project_id' => $project->id]);
            $tags = Tag::factory(3)->create();

            $issues->each(function ($issue) use ($tags) {
                $issue->tags()->attach($tags->random(2));
                Comment::factory(10)->create(['issue_id' => $issue->id]);
                $issue->users()->attach(User::all()->random(2));
            });
        });
    }
}
