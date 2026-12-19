<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $reseps = Resep::query()
            ->whereNotNull('slug')
            ->orderBy('id')
            ->get(['slug', 'updated_at']);

        return response()
            ->view('seo.sitemap', compact('reseps'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
