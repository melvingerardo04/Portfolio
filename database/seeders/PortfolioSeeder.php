<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * All portfolio content lives in resources/data/portfolio.json.
 * That same file powers the static (Vercel) build, so edit it once and both stay in sync.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(resource_path('data/portfolio.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            Profile::query()->delete();
            Project::query()->delete();
            Skill::query()->delete();
            Experience::query()->delete();

            Profile::create($data['profile']);

            foreach ($data['projects'] as $i => $project) {
                Project::create($project + [
                    'slug' => Str::slug($project['title']),
                    'sort_order' => $i,
                ]);
            }

            $order = 0;
            foreach ($data['skills'] as $group) {
                foreach ($group['items'] as $name) {
                    Skill::create(['name' => $name, 'category' => $group['category'], 'sort_order' => $order++]);
                }
            }

            foreach ($data['experiences'] as $i => $experience) {
                Experience::create($experience + ['sort_order' => $i]);
            }
        });
    }
}
