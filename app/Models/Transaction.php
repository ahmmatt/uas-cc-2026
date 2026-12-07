<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'cashier_name',
        'items',
        'total_amount',
        'served_by_replica',
        'receipt_object_key',
        'archived_to_s3',
    ];

    protected $casts = [
        'items' => 'array',
        'archived_to_s3' => 'boolean',
    ];
}
