<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingData extends Model
{
    protected $table = 'training_data';

    protected $fillable = ['complaint', 'diagnosis'];
}
