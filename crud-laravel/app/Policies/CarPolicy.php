<?php

namespace App\Policies;

use App\Models\Car;
use App\Models\User;

class CarPolicy
{
    /**
     * Ver todos los coches
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Ver un coche concreto
     */
    public function view(User $user, Car $car): bool
    {
        return true;
    }

    /**
     * Crear coche
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Editar coche
     * Solo owner o admin (id = 1)
     */
    public function update(User $user, Car $car): bool
    {
        return $user->id === $car->user_id || $user->id === 1;
    }

    /**
     * Eliminar coche
     * Solo owner o admin
     */
    public function delete(User $user, Car $car): bool
    {
        return $user->id === $car->user_id || $user->id === 1;
    }

    /**
     * Restaurar
     */
    public function restore(User $user, Car $car): bool
    {
        return $user->id === 1;
    }

    /**
     * Borrado permanente
     */
    public function forceDelete(User $user, Car $car): bool
    {
        return $user->id === 1;
    }
}