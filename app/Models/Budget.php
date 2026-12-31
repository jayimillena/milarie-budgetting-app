<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['month', 'net_pay', 'amounts'];

    protected function casts(): array
    {
        return [
            'net_pay' => 'integer',
            'amounts' => 'array',
        ];
    }
}
