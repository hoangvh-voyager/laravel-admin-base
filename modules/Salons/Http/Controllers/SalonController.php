<?php

namespace Modules\Salons\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Salons\Contracts\CurrentSalon;
use Modules\Salons\Exceptions\SalonActionNotAllowed;
use Modules\Salons\Http\Requests\StoreSalonRequest;
use Modules\Salons\Http\Requests\UpdateSalonRequest;
use Modules\Salons\Models\Salon;
use Modules\Salons\Repositories\Contracts\SalonRepository;
use Modules\Salons\Services\SalonService;

class SalonController extends Controller
{
    public function __construct(
        private readonly SalonRepository $salons,
        private readonly SalonService $service,
        private readonly CurrentSalon $current,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Salon::class);

        $filters = ['search' => trim((string) $request->query('search', ''))];
        $actor = $request->user();
        $currentId = $this->current->id();

        $salons = $this->salons
            ->paginateForAdmin($filters, (int) config('admin.per_page'))
            ->through(fn (Salon $salon) => [
                'id' => $salon->id,
                'name' => $salon->name,
                'phone' => $salon->phone,
                'address' => $salon->address,
                'is_active' => $salon->is_active,
                'branches_count' => (int) $salon->getAttribute('branches_count'),
                'members_count' => (int) $salon->getAttribute('members_count'),
                'is_current' => $salon->id === $currentId,
                'can' => [
                    'update' => $actor->can('update', $salon),
                    'delete' => $actor->can('delete', $salon),
                    'select' => $actor->can('select', $salon) && $salon->is_active,
                ],
            ]);

        return Inertia::render('Salons::salons/index', [
            'salons' => $salons,
            'filters' => $filters,
            'can' => [
                'create' => $actor->can('create', Salon::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Salon::class);

        return Inertia::render('Salons::salons/form', [
            'salon' => null,
            'people' => $this->salons->memberOptions(null),
        ]);
    }

    public function store(StoreSalonRequest $request): RedirectResponse
    {
        /** @var array{name: string, phone?: string|null, address?: string|null} $data */
        $data = $request->validated();

        $this->service->create($data, $request->boolean('is_active'), $this->memberIds($request));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Salon created.')]);

        return to_route('admin.salons.index');
    }

    public function edit(Salon $salon): Response
    {
        Gate::authorize('update', $salon);

        return Inertia::render('Salons::salons/form', [
            'salon' => [
                'id' => $salon->id,
                'name' => $salon->name,
                'phone' => $salon->phone,
                'address' => $salon->address,
                'is_active' => $salon->is_active,
                'members' => $this->salons->memberIds($salon),
            ],
            'people' => $this->salons->memberOptions($salon),
        ]);
    }

    public function update(UpdateSalonRequest $request, Salon $salon): RedirectResponse
    {
        /** @var array{name: string, phone?: string|null, address?: string|null} $data */
        $data = $request->validated();

        $this->service->update($salon, $data, $request->boolean('is_active'), $this->memberIds($request));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Salon updated.')]);

        return to_route('admin.salons.index');
    }

    public function destroy(Salon $salon): RedirectResponse
    {
        Gate::authorize('delete', $salon);

        $this->service->delete($salon);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Salon deleted.')]);

        return back();
    }

    public function select(Salon $salon): RedirectResponse
    {
        Gate::authorize('select', $salon);

        try {
            $this->service->select($salon);
        } catch (SalonActionNotAllowed $e) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $e->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('You are now working in :name.', ['name' => $salon->name])]);

        return back();
    }

    /**
     * @return list<int>
     */
    private function memberIds(Request $request): array
    {
        return array_values(array_map(intval(...), (array) $request->input('members', [])));
    }
}
