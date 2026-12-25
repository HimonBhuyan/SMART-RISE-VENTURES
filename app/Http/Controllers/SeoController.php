<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $services = Service::query()->orderBy('order_number')->get(['slug', 'updated_at']);
        $now = now()->toAtomString();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('services.index'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('about'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact.create'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('quote.create'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.9'],
        ];

        foreach ($services as $service) {
            $urls[] = [
                'loc' => route('services.show', $service->slug),
                'lastmod' => ($service->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
