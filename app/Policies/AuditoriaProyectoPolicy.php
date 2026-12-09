<?php

namespace App\Policies;

use App\Models\AuditoriaProyecto;
use App\Models\User;

class AuditoriaProyectoPolicy
{
    /**
     * Solo Fiscal puede ver auditoría
     */
    public function viewAny(User $user): bool
    {
        return $user->isFiscal();
    }

    /**
     * Solo Fiscal puede ver detalles de auditoría
     */
    public function view(User $user, AuditoriaProyecto $auditoria): bool
    {
        return $user->isFiscal();
    }
}
