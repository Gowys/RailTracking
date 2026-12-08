<?php
// app/Models/Train.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    use HasFactory;

    protected $table = 'trains';
    protected $primaryKey = 'TrainNumber';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['TrainNumber', 'TrainName', 'Route', 'Status', 'Latitude', 'Longitude'];
}
