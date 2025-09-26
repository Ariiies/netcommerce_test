<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Task;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    // campo que se puede asignar masivamente
    protected $fillable = ['name', ]; 

    // funcion que define la relacion uno a muchos entre Company y Task
    public function tasks(): HasMany
    {
        // aunque no es necesario especificar las llaves, me gusta hacerlo para tenerlo claro
        return $this->hasMany(Task::class, 'company_id', 'id');
    }
}
