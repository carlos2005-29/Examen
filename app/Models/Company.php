<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Company extends Model
{
    use HasFactory;

    protected $primaryKey = 'idcompany';
    public $incrementing = true;

    protected $fillable = [
        'company_name',
        'legal_representative_name',
        'legal_representative_lastname',
        'legal_representative_dni',
        'nit',
        'person_type',
        'legal_representative_email',
        'legal_name_company',
        'pdf_single_tax_registry',
        'users_iduser',
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    protected $allowIncluded = [
        'user',
        'categories',
        'products',
        'services',
        'orders',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'idcompany',
        'company_name',
        'nit',
        'legal_representative_email',
        'person_type',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'idcompany',
        'company_name',
        'nit',
        'legal_representative_email',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a uno con la tabla 'users'. Una empresa pertenece a un usuario.
    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser', 'id');
    }

    // Relación uno a muchos con la tabla 'categories'. Una empresa puede tener muchas categorías.
    public function categories()
    {
        return $this->hasMany(Category::class, 'companies_idcompany', 'idcompany');
    }

    // Relación uno a muchos con la tabla 'products'. Una empresa puede tener muchos productos.
    public function products()
    {
        return $this->hasMany(Product::class, 'companies_idcompany', 'idcompany');
    }

    // Relación uno a muchos con la tabla 'services'. Una empresa puede tener muchos servicios.
    public function services()
    {
        return $this->hasMany(Service::class, 'companies_idcompany', 'idcompany');
    }

    // Relación uno a muchos con la tabla 'orders'. Una empresa puede tener muchas órdenes.
    public function orders()
    {
        return $this->hasMany(Order::class, 'companies_idcompany', 'idcompany');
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
