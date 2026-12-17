<?php

namespace App\Models\HumanResources\JobApplication;

use Illuminate\Database\Eloquent\Model;

/**
 * Base of the option lists managed under Modül Ayarları (interview types,
 * invitation methods, application sources, negative-outcome reasons).
 *
 * @property int $id
 * @property string $key
 * @property string $name
 * @property bool $is_protected
 * @property int $sort_order
 */
abstract class JobApplicationLookup extends Model
{
    protected $fillable = ['key', 'name', 'is_protected', 'sort_order'];

    protected $casts = [
        'is_protected' => 'boolean',
        'sort_order' => 'integer',
    ];

    /** Whether any record still points at this option (blocks deletion). */
    abstract public function isInUse(): bool;
}
