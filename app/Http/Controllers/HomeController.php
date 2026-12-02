<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $name = config('name');

        return Inertia::render('Home')->withViewData([
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        '@id' => url('/') . '#website',
                        'url' => url('/'),
                        'name' => $name,
                        'inLanguage' => 'en',
                    ],
                    [
                        '@type' => 'WebApplication',
                        'name' => $name,
                        'url' => url('/'),
                        'applicationCategory' => 'LifestyleApplication',
                        'operatingSystem' => 'Any',
                        'description' => 'Turn daily goals, calories and habits into quests. Earn XP, raise your stats and keep your streak alive.',
                    ],
                ],
            ],
        ]);
    }
}
