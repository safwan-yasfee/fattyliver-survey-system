<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitRevision extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Revision status constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_APPLIED = 'applied';

    /*
    |--------------------------------------------------------------------------
    | Mass assignment protection
    |--------------------------------------------------------------------------
    */

    protected $guarded = ['*'];

    /*
    |--------------------------------------------------------------------------
    | Protect sensitive information during serialization
    |--------------------------------------------------------------------------
    */

    protected $hidden = [

        'previous_values',

        'corrected_values',

        'correction_reason',

        'rejection_reason',

    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute encryption and casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [

            'changed_fields' => 'array',

            'previous_values' => 'encrypted:array',

            'corrected_values' => 'encrypted:array',

            'correction_reason' => 'encrypted',

            'rejection_reason' => 'encrypted',

            'approved_at' => 'datetime',

            'applied_at' => 'datetime',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical visit
    |--------------------------------------------------------------------------
    */

    public function visit(): BelongsTo
    {
        return $this->belongsTo(

            Visit::class,

            'visit_id',

            'visit_id'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Responsible users
    |--------------------------------------------------------------------------
    */

    public function requester(): BelongsTo
    {
        return $this->belongsTo(

            User::class,

            'requested_by'

        );
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(

            User::class,

            'approved_by'

        );
    }

    public function appliedBy(): BelongsTo
    {
        return $this->belongsTo(

            User::class,

            'applied_by'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Status helpers
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool
    {
        return $this->status
            === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status
            === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status
            === self::STATUS_REJECTED;
    }

    public function isApplied(): bool
    {
        return $this->status
            === self::STATUS_APPLIED;
    }
}