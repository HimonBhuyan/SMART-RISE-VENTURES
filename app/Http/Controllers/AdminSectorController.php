<?php

namespace App\Http\Controllers;

use App\Models\IndustrySector;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSectorController extends Controller
{
    public function index(): View
    {
        return view('admin.sectors.index', [
            'sectors' => IndustrySector::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $nextOrder = (int) IndustrySector::max('sort_order') + 1;

        return view('admin.sectors.form', [
            'sector' => new IndustrySector(['sort_order' => $nextOrder]),
            'services' => Service::query()->orderBy('order_number')->get(['title', 'slug']),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSector($request);
        $sector = IndustrySector::create($data);

        return redirect()
            ->route('admin.sectors.index')
            ->with('status', "Created industry sector \"{$sector->name}\".");
    }

    public function edit(IndustrySector $sector): View
    {
        return view('admin.sectors.form', [
            'sector' => $sector,
            'services' => Service::query()->orderBy('order_number')->get(['title', 'slug']),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, IndustrySector $sector): RedirectResponse
    {
        $data = $this->validateSector($request, $sector);
        $sector->update($data);

        return redirect()
            ->route('admin.sectors.index')
            ->with('status', "Updated industry sector \"{$sector->name}\".");
    }

    public function destroy(IndustrySector $sector): RedirectResponse
    {
        $name = $sector->name;
        $sector->delete();

        return redirect()
            ->route('admin.sectors.index')
            ->with('status', "Deleted industry sector \"{$name}\".");
    }

    private function validateSector(Request $request, ?IndustrySector $sector = null): array
    {
        $validated = $request->validate([
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
            'name' => ['required', 'string', 'min:2', 'max:140'],
            'slug' => [
                'nullable',
                'string',
                'max:140',
                Rule::unique('industry_sectors', 'slug')->ignore($sector?->id),
            ],
            'summary' => ['required', 'string', 'max:600'],
            'key_challenges_text' => ['nullable', 'string', 'max:3000'],
            'recommended_services' => ['nullable', 'array'],
            'recommended_services.*' => ['string', 'max:140'],
        ]);

        $slug = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        $challenges = collect(preg_split('/\r\n|\r|\n/', $validated['key_challenges_text'] ?? '') ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();

        return [
            'sort_order' => (int) $validated['sort_order'],
            'name' => $validated['name'],
            'slug' => $slug,
            'summary' => $validated['summary'],
            'key_challenges' => $challenges,
            'recommended_services' => array_values($validated['recommended_services'] ?? []),
        ];
    }
}

