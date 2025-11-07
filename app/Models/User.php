<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        // Usar nombres EXACTOS de las columnas de la migración
        'name',
        'lastname',
        'email',
        'country',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Las posibles relaciones (includes) que se pueden cargar
    // a través de query parameters en la API
    protected $allowIncluded = [
        'roles',
        'deliveries',
        'companies',
        'carts',
        'orders',
    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'id',
        'name',
        'lastname',
        'email',
        'country',
        'phone',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'id',
        'name',
        'lastname',
        'email',
    ];

    // RELACIONES CON OTRAS TABLAS

    // Relación muchos a muchos con la tabla 'roles'. Un usuario puede tener muchos roles.
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_users', 'users_iduser', 'roles_idrole');
    }

    // Relación uno a muchos con la tabla 'deliveries'. Un usuario puede tener muchos deliveries.
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'users_iduser', 'id');
    }

    // Relación uno a muchos con la tabla 'companies'. Un usuario puede tener muchas empresas.
    public function companies()
    {
        return $this->hasMany(Company::class, 'users_iduser', 'id');
    }

    // Relación uno a muchos con la tabla 'carts'. Un usuario puede tener muchos carritos.
    public function carts()
    {
        return $this->hasMany(Cart::class, 'users_iduser', 'id');
    }

    // Relación uno a muchos con la tabla 'orders'. Un usuario puede tener muchas órdenes.
    public function orders()
    {
        return $this->hasMany(Order::class, 'users_iduser', 'id');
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
