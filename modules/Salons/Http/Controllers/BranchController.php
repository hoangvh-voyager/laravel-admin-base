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
use Modules\Salons\Http\Requests\StoreBranchRequest;
use Modules\Salons\Http\Requests\UpdateBranchRequest;
use Modules\Salons\Models\Branch;
use Modules\Salons\Repositories\Contracts\BranchRepository;
use Modules\Salons\Services\BranchService;

class BranchController extends Controller
{
    public function __construct(
        private readonly BranchRepository $branches,
        private readonly BranchService $service,
        private readonly CurrentSalon $salon,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Branch::class);

        $filters = ['search' => trim((string) $request->query('search', ''))];
        $actor = $request->user();
        $salonId = $this->salon->id();

        $branches = $salonId === null ? null : $this->branches
            ->paginateForSalon($salonId, $filters, (int) config('admin.per_page'))
            ->through(fn (Branch $branch) => [
                'id' => $branch->id,
                'name' => $branch->name,
                'phone' => $branch->phone,
                'address' => $branch->address,
                'is_active' => $branch->is_active,
                'can' => [
                    'update' => $actor->can('update', $branch),
                    'delete' => $actor->can('delete', $branch),
                ],
            ]);

        return Inertia::render('Salons::branches/index', [
            'salon' => $this->salon->summary(),
            'branches' => $branches,
            'filters' => $filters,
            'can' => [
                'create' => $salonId !== null && $actor->can('create', Branch::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Branch::class);
        abort_if($this->salon->id() === null, 404);

        return Inertia::render('Salons::branches/form', [
            'branch' => null,
            'salon' => $this->salon->summary(),
        ]);
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        /** @var array{name: string, phone?: string|null, address?: string|null} $data */
        $data = $request->validated();

        $this->service->create($this->salonId(), $data, $request->boolean('is_active'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Branch created.')]);

        return to_route('admin.branches.index');
    }

    public function edit(Branch $branch): Response
    {
        Gate::authorize('update', $branch);

        return Inertia::render('Salons::branches/form', [
            'branch' => [
                'id' => $branch->id,
                'name' => $branch->name,
                'phone' => $branch->phone,
                'address' => $branch->address,
                'is_active' => $branch->is_active,
            ],
            'salon' => $this->salon->summary(),
        ]);
    }

    public function update(UpdateBranchRequest $request, Branch $branch): RedirectResponse
    {
        /** @var array{name: string, phone?: string|null, address?: string|null} $data */
        $data = $request->validated();

        $this->service->update($branch, $data, $request->boolean('is_active'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Branch updated.')]);

        return to_route('admin.branches.index');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        Gate::authorize('delete', $branch);

        try {
            $this->service->delete($branch);
        } catch (SalonActionNotAllowed $e) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $e->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Branch deleted.')]);

        return back();
    }

    /**
     * Branches always belong to a salon, so there is nothing to add until
     * the user works in one.
     */
    private function salonId(): int
    {
        return $this->salon->id() ?? abort(404);
    }
}
