<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * Ini adalah pengaman untuk mencegah data yang tidak diinginkan masuk saat
     * menggunakan metode create() atau update().
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'priority',
        'due_date',
        'is_completed',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     * Ini memastikan bahwa data yang Anda dapatkan dari model memiliki tipe yang benar.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date',
    ];
}
