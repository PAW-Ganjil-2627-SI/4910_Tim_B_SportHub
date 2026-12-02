<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk data pelanggan & member SportHub.
 */
class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'level_member',
        'alamat',
    ];

    public const LEVEL = ['Basic', 'Gold', 'VIP'];
}
