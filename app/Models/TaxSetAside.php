<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxSetAside extends Model
{
    protected $table = 'tax_set_asides';

    protected $fillable = ['period', 'set_aside', 'paid_in', 'note'];

    protected $casts = ['set_aside' => 'decimal:2', 'paid_in' => 'boolean'];
}
