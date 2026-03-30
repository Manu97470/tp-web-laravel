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
        "facturable",
        "project_id"
    ];

    protected $casts = [
        'facturable' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
