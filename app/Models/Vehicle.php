<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Vehicle extends Model
{
    use HasFactory;

    protected $primaryKey = 'idvehicle';
    public $incrementing = true;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'plate',
        'type',
        'deliveries_iddelivery',
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    protected $allowIncluded = [
        'delivery',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'idvehicle',
        'brand',
        'model',
        'plate',
        'type',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'idvehicle',
        'brand',
        'model',
        'year',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a uno con la tabla 'deliveries'. Un vehículo pertenece a un delivery.
    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'deliveries_iddelivery', 'iddelivery');
    }

    // SCOPES

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) {
            return;
        }

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';

            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }

            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));

            if ($perPage) {
                return $query->paginate($perPage);
            }
        }

        return $query->get();
    }
}
