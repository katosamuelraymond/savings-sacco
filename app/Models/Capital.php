<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capital extends Model
{
    use HasFactory;
    
    protected $fillable = [ // Fixed typo: was 'fillables'
        'name',
        'gender', // Fixed typo: was 'gendar'
        'dob',
        'address',
        'phone',
        'email',
        'job_type',
        'national_id',
        'password',
        'confirm_password',
    ];

    protected $hidden = [
        'password',
        'confirm_password',
    ];

    protected $casts = [
        'dob' => 'date',
    ];
}