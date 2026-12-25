<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminServiceController extends Controller
{
    private const CATEGORIES = [
        'Integrated Solutions',
        'Soft Services',
        'Security & Access',
        'Hard Services',
        'Hospitality & Support',
        'Specialized Hygiene',
        'Grounds & External',
        'Workforce & Compliance',
    ];

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->orderBy('order_number')->get(),
        ]);
    }

    public function create(): View
    {
        $nextOrder = (int) Service::max('order_number') + 1;

        return view('admin.services.form', [
            'service' => new Service(['order_number' => $nextOrder, 'is_featured' => true]),
            'categories' => self::CATEGORIES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $service = Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Created service vertical \"{$service->title}\".");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => self::CATEGORIES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request, $service);
        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Updated service vertical \"{$service->title}\".");
    }

    public function toggleFeatured(Service $service): RedirectResponse
    {
        $service->update(['is_featured' => ! $service->is_featured]);

        return back()->with(
            'status',
            $service->is_featured
                ? "\"{$service->title}\" is now featured on the homepage."
                : "\"{$service->title}\" removed from featured highlights."
        );
    }

    public function destroy(Service $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Deleted service vertical \"{$title}\".");
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        $validated = $request->validate([
            'order_number' => ['required', 'integer', 'min:1', 'max:999'],
            'title' => ['required', 'string', 'min:2', 'max:140'],
            'slug' => [
                'nullable',
                'string',
                'max:140',
                Rule::unique('services', 'slug')->ignore($service?->id),
            ],
            'category' => ['required', 'string', 'max:80'],
            'tagline' => ['required', 'string', 'max:200'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:4000'],
            'response_time' => ['required', 'string', 'max:80'],
            'icon_key' => ['nullable', 'string', 'max:60'],
            'scope_items_text' => ['nullable', 'string', 'max:4000'],
            'sla_highlights_text' => ['nullable', 'string', 'max:4000'],
            'sectors_text' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $slug = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        return [
            'order_number' => (int) $validated['order_number'],
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'tagline' => $validated['tagline'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'response_time' => $validated['response_time'],
            'icon_key' => $validated['icon_key'] ?: 'building',
            'scope_items' => $this->linesToArray($validated['scope_items_text'] ?? ''),
            'sla_highlights' => $this->linesToArray($validated['sla_highlights_text'] ?? ''),
            'sectors' => $this->linesToArray($validated['sectors_text'] ?? ''),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function linesToArray(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();
    }
}

