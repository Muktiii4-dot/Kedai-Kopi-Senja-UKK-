<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_RECEIVED = 'received';

    public const STATUS_CANCELLED = 'cancelled';

    public const PRICE_MANUAL = 'manual';

    public const PRICE_API = 'api';

    public const PRICE_FALLBACK = 'fallback';

    protected $fillable = [
        'id_manager',
        'tanggal_pembelian',
        'total_pembelian',
        'status',
        'supplier_nama',
        'supplier_ref',
        'sumber_harga',
        'catatan',
        'received_at',
        'cancelled_at',
    ];

    protected $casts = [
        'tanggal_pembelian' => 'date',
        'total_pembelian' => 'decimal:2',
        'received_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            PurchaseDetail::class,
            'id_pembelian'
        );
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'id_manager');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(
            StockMovement::class,
            'id_pembelian'
        );
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isReceived(): bool
    {
        return $this->status === self::STATUS_RECEIVED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }
}
