<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceTimeEntry extends Model
{
    use HasFactory;

    protected $table = 'invoice_time_entries';

    protected $fillable = [
        'invoice_id',
        'time_entry_id',
    ];
}
