<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(Request $request): View
    {
        $page = $request->route('page');

        if ($page['path'] === '/sell/calculator/page') {
            $pageId = (int) $request->query('pageId', 0);
            $registry = require base_path('routes/page_registry.php');

            foreach ($registry as $candidate) {
                if (
                    $candidate['path'] === $page['path']
                    && str_contains($candidate['url'], 'pageId='.$pageId)
                ) {
                    $page = $candidate;
                    break;
                }
            }
        }

        $view = $page['number'] === 1 ? 'pages.home' : 'pages.show';

        return view($view, [
            'page' => $page,
            'routeParameters' => $request->route()->parametersWithoutNulls(),
        ]);
    }

    public function fallback(): Response
    {
        return response()->view('pages.show', [
            'page' => [
                'number' => 404,
                'section' => 'Error and System Pages',
                'title' => '404 Not Found',
                'url' => '/errors/404',
                'path' => '/errors/404',
                'purpose' => 'Page not found',
                'route_name' => 'page.404',
            ],
            'routeParameters' => [],
        ], 404);
    }
}
