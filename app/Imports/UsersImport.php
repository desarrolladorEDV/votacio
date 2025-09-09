<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
     * Recibe cada fila del Excel y convierte el nombre del rol en su ID correspondiente.
     */
    public function model(array $row)
    {
        // Usamos 'contrasena' tal como viene en el CSV
        $password = $row['contrasena'] ?? null;
        if (!$password) {
            throw new \Exception("No se encontró la contraseña en la fila.");
        }
    
        $role = Role::where('name', $row['rol'])->first();
        if (!$role) {
            throw new \Exception("El rol '{$row['rol']}' no existe.");
        }
    
        return new User([
            'documento'  => $row['documento'],
            'first_name' => $row['nombre'],
            'last_name'  => $row['apellido'],
            'email'      => $row['correo'],
            'password'   => Hash::make($password),
            'role_id'    => $role->id,
            'has_voted'  => false,
        ]);
    }
    
}
