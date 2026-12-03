<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function showRegister()
    {
        return Inertia::render('Register', [
            'minAge' => 18,
            'gender' => ['male', 'female', 'other'],
        ])->withViewData([
            'seo' => [
                'title' => 'Create your player | QuestLog',
                'description' => 'Create your free QuestLog account. Turn daily goals, calories and habits into quests and level up your real life.',
                'robots' => 'noindex, follow',
            ],
        ]);
    }
}
