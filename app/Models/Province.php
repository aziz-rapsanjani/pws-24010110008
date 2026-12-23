<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

# [Fillable(['code', 'name'])]
class Province extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'code',
        'name',
        // tambahkan nama kolom lain jika ada
    ];

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}

# [Fillable] adalah gaya baru Laravel 13, fungsinya sama dengan Province otomatis terhubung ke tabel protected $fillable . Model provinces dengan primary key yang dihapus hanya ditandai di kolom id . deleted_at , tidak benar-benar hilang.
