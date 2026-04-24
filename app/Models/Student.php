<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'nisn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nisn', 'nis', 'user_id', 'name', 'class_id', 'address', 'phone_number', 'spp_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function spp()
    {
        return $this->belongsTo(Spp::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'nisn', 'nisn');
    }
}
