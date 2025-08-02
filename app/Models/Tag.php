<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 */
class Tag extends Model
{
    use HasFactory;

    public $fillable = [
        'name',
        'type',
    ];
}
