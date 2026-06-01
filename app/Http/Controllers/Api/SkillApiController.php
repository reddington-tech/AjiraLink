<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SkillApiController extends Controller
{
    public function index(): JsonResponse
    {
        $skills = Skill::all();

        return response()->json([
            'success' => true,
            'data' => $skills,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Skill::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills',
            'slug' => 'required|string|max:255|unique:skills',
            'description' => 'nullable|string',
        ]);

        $skill = Skill::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Skill created successfully',
            'data' => $skill,
        ], 201);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        $skills = Skill::where('name', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $skills,
        ]);
    }
}
