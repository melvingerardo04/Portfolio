<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /** Render the SPA shell with the portfolio data embedded (no loading flash). */
    public function index(): View
    {
        $data = $this->data();

        return view('app', [
            'portfolio' => $data,
            'profile' => $data['profile'],
        ]);
    }

    /** JSON API: GET /api/portfolio */
    public function show(): JsonResponse
    {
        return response()->json($this->data());
    }

    private function data(): array
    {
        return [
            'profile' => Profile::query()->first(),
            'projects' => Project::query()->ordered()->get(),
            'skills' => Skill::query()->orderBy('sort_order')->get()
                ->groupBy('category')
                ->map(fn ($group, $category) => [
                    'category' => $category,
                    'items' => $group->pluck('name')->values(),
                ])
                ->values(),
            'experiences' => Experience::query()
                ->orderByRaw('end_date IS NOT NULL')
                ->orderByDesc('start_date')
                ->get(),
        ];
    }
}
