<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    protected $fillable = [ //CAMPOS A LOS QUE SE LES PUEDE ASIGANAR MASIVAMENTE
        'title',
        'description',
        'completed',
        'is_done',
        'due_date',
    ];

    protected $casts = [ //SON CASTEOS UTILES, UNO BOOLEAN Y EL OTRO DE TIPO FECHA
        'is_done'=>'boolean',
        'due_date'=>'date',
        'completed' => 'boolean'
    ];

    public function getStatusLabelAttribute(){
        return $this->is_done ? 'Completada':'Pendiente';
    }
}
