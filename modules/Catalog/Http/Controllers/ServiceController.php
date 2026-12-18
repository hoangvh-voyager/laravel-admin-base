<?php

namespace Modules\Catalog\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Catalog\Http\Requests\StoreServiceRequest;
use Modules\Catalog\Http\Requests\UpdateServiceRequest;
use Modules\Catalog\Models\Service;
use Modules\Catalog\Repositories\Contracts\ServiceRepository;
use Modules\Catalog\Services\CatalogService;
use Modules\Salons\Contracts\CurrentSalon;

class ServiceController extends Controller
{
    private const STATUSES = ['active', 'inactive'];

    public function __construct(
        private readonly ServiceRepository $services,
        private readonly CatalogService $catalog,
        private readonly CurrentSalon $salon,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Service::class);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category' => trim((string) $request->query('category', '')),
            'status' => in_array($request->query('status'), self::STATUSES, true) ? (string) $request->query('status') : '',
        ];

        $actor = $request->user();
        $salonId = $this->salon->id();

        $services = $salonId === null ? null : $this->services
            ->paginateForSalon($salonId, $filters, (int) config('admin.per_page'))
            ->through(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
                'category' => $service->category,
                'duration_minutes' => $service->duration_minutes,
                'price' => $service->price,
                'is_active' => $service->is_active,
                'can' => [
                    'update' => $actor->can('update', $service),
                    'delete' => $actor->can('delete', $service),
                ],
            ]);

        return Inertia::render('Catalog::services/index', [
            'salon' => $this->salon->summary(),
            'services' => $services,
            'filters' => $filters,
            'categories' => $salonId === null ? [] : $this->services->categoriesForSalon($salonId),
            'can' => [
                'create' => $salonId !== null && $actor->can('create', Service::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Service::class);

        return Inertia::render('Catalog::services/form', [
            'service' => null,
            'categories' => $this->services->categoriesForSalon($this->salonId()),
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        /** @var array{name: string, category?: string|null, duration_minutes: int|string, price: int|string, description?: string|null} $data */
        $data = $request->validated();

        $this->catalog->create($this->salonId(), $data, $request->boolean('is_active'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Service created.')]);

        return to_route('admin.services.index');
    }

    public function edit(Service $service): Response
    {
        Gate::authorize('update', $service);

        return Inertia::render('Catalog::services/form', [
            'service' => [
                'id' => $service->id,
                'name' => $service->name,
                'category' => $service->category,
                'duration_minutes' => $service->duration_minutes,
                'price' => $service->price,
                'description' => $service->description,
                'is_active' => $service->is_active,
            ],
            'categories' => $this->services->categoriesForSalon($service->salon_id),
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        /** @var array{name: string, category?: string|null, duration_minutes: int|string, price: int|string, description?: string|null} $data */
        $data = $request->validated();

        $this->catalog->update($service, $data, $request->boolean('is_active'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Service updated.')]);

        return to_route('admin.services.index');
    }

    public function destroy(Service $service): RedirectResponse
    {
        Gate::authorize('delete', $service);

        $this->catalog->delete($service);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Service deleted.')]);

        return back();
    }

    /**
     * Services always belong to a salon, so there is nothing to add until
     * the user works in one.
     */
    private function salonId(): int
    {
        return $this->salon->id() ?? abort(404);
    }
}
