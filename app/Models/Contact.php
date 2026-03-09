<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
class Contact extends Model
{
    use HasFactory;

    protected $table = "contacts";

    protected $fillable = [
     "user_id",
     "name",
     "email",
     "phone",
     "image",
    ];

    public function user() {
       return $this->belongsTo(User::class);
    }
}
