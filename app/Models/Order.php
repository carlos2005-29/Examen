<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Order extends Model
{
    use HasFactory;

    protected $primaryKey = 'idorder';
    public $incrementing = true;

    protected $fillable = [
        'date',
        'name_customer',
        'address',
        'phone',
        'status',
        'quantity',
        'products_idproduct',
        'services_idservice',
        'companies_idcompany',
        'users_iduser',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    protected $allowIncluded = [
        'user',
        'product',
        'service',
        'company',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'idorder',
        'name_customer',
        'status',
        'phone',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'idorder',
        'date',
        'name_customer',
        'status',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a uno con la tabla 'users'. Una orden pertenece a un usuario.
    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser', 'id');
    }

    // Relación muchos a uno con la tabla 'products'. Una orden puede tener un producto.
    public function product()
    {
        return $this->belongsTo(Product::class, 'products_idproduct', 'idproduct');
    }

    // Relación muchos a uno con la tabla 'services'. Una orden puede tener un servicio.
    public function service()
    {
        return $this->belongsTo(Service::class, 'services_idservice', 'idservice');
    }

    // Relación muchos a uno con la tabla 'companies'. Una orden pertenece a una empresa.
    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_idcompany', 'idcompany');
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
