<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Something a salon sells: a haircut, a facial, a gel manicure.
 *
 * @property int $id
 * @property int $salon_id
 * @property string $name
 * @property string|null $category
 * @property int $duration_minutes
 * @property int $price Whole Vietnamese dong, no decimals.
 * @property string|null $description
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['salon_id', 'name', 'category', 'duration_minutes', 'price', 'description', 'is_active'])]
class Service extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
