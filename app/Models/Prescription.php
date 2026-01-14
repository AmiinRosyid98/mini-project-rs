<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'examination_id',
        'status',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Relationships
     */
    public function examination()
    {
        return $this->belongsTo(Examination::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Scopes
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Helpers
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function markAsPaid(): void
    {
        $this->update(['status' => 'paid']);
    }
}
