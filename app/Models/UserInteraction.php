<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInteraction extends Model
{
    protected $fillable = [
        'user_id',
        'interaction_type',
        'interaction_details',
        'page_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
?>
