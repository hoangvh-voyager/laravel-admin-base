<?php

namespace App\Core\Repositories;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent version of the base repository. Set $model and add your own
 * query methods in the subclass.
 *
 * @template TModel of Model
 *
 * @implements Repository<TModel>
 */
abstract class EloquentRepository implements Repository
{
    /**
     * @var class-string<TModel>
     */
    protected string $model;

    public function query(): Builder
    {
        return $this->model::query();
    }

    public function find(int|string $id): ?Model
    {
        return $this->query()->find($id);
    }

    public function findOrFail(int|string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function create(array $attributes): Model
    {
        return $this->query()->create($attributes);
    }

    public function update(Model $model, array $attributes): Model
    {
        $model->fill($attributes)->save();

        return $model;
    }

    public function delete(Model $model): void
    {
        $model->delete();
    }
}
