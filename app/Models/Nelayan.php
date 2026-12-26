<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nelayan extends Model
{
    protected $table = 'nelayan';

    protected $primaryKey = 'id_nelayan';

    protected $fillable = [
        'id_pengelola',
        'nama_nelayan',
        'alamat',
        'no_kontak',
    ];
    public function ikans(): HasMany
    {
        return $this->hasMany(Ikan::class, 'id_nelayan', 'id_nelayan');
    }
}
