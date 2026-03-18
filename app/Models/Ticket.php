<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = "tickets";
    protected $fillable = [
        "title",
        "description",
        "priority",
        "status",
        "facturable"
    ];
    public function tickets() {
        return $this->hasMany(Ticket::class);
    }
}
