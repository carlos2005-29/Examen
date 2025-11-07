<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'idproduct';
    public $incrementing = true;

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'idproduct';
    }

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'image',
        'categories_idcategory',
        'companies_idcompany',
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    protected $allowIncluded = [
        'category',
        'company',
        'carts',
        'orders',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'idproduct',
        'name',
        'description',
        'price',
        'quantity',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'idproduct',
        'name',
        'price',
        'quantity',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a uno con la tabla 'categories'. Un producto pertenece a una categoría.
    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_idcategory', 'idcategory');
    }

    // Relación muchos a uno con la tabla 'companies'. Un producto pertenece a una empresa.
    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_idcompany', 'idcompany');
    }

    // Relación uno a muchos con la tabla 'carts'. Un producto puede estar en muchos carritos.
    public function carts()
    {
        return $this->hasMany(Cart::class, 'products_idproduct', 'idproduct');
    }

    // Relación uno a muchos con la tabla 'orders'. Un producto puede estar en muchas órdenes.
    public function orders()
    {
        return $this->hasMany(Order::class, 'products_idproduct', 'idproduct');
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
