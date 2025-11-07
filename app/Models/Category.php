<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'idcategory';
    public $incrementing = true;

    protected $fillable = [
        'name',
        'description',
        'companies_idcompany',
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    protected $allowIncluded = [
        'company',
        'products',
        'services',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'idcategory',
        'name',
        'description',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'idcategory',
        'name',
        'description',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a uno con la tabla 'companies'. Una categoría pertenece a una empresa.
    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_idcompany', 'idcompany');
    }

    // Relación uno a muchos con la tabla 'products'. Una categoría puede tener muchos productos.
    public function products()
    {
        return $this->hasMany(Product::class, 'categories_idcategory', 'idcategory');
    }

    // Relación uno a muchos con la tabla 'services'. Una categoría puede tener muchos servicios.
    public function services()
    {
        return $this->hasMany(Service::class, 'categories_idcategory', 'idcategory');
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
