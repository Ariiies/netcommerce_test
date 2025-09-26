<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    // campos que se pueden asignar masivamente
    protected $fillable = [
        'user_id', 'company_id', 'name', 'description', 'is_completed', 'start_at', 'expires_at'];

   // funcion que define la relacion inversa muchos a uno entre Task y Company
    public function company(): BelongsTo
    {
        // aunque no es necesario especificar las llaves, me gusta hacerlo para tenerlo claro
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    // funcion que define la relacion inversa muchos a uno entre Task y User
    public function user(): BelongsTo
    {
        // aunque no es necesario especificar las llaves, me gusta hacerlo para tenerlo claro
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
