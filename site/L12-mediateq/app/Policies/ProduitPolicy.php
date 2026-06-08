<?php

namespace App\Policies;

use App\Models\Produit;
use App\Models\User;

class ProduitPolicy
{
    /**
     * Détermine si l'utilisateur peut créer un produit.
     */
    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour un produit.
     */
    public function update(User $user, Produit $produit): bool
    {
        // Utilise $produit pour satisfaire l'analyse statique et exprimer l'intention
        return $this->isAdmin($user) && $produit->getKey() !== null;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un produit.
     */
    public function delete(User $user, Produit $produit): bool
    {
        return $this->isAdmin($user) && $produit->getKey() !== null;
    }

    /**
     * Règle simple d'admin: ici, on considère l'utilisateur #1 comme admin.
     * Vous pourrez remplacer cette logique par un vrai système de rôles.
     */
    protected function isAdmin(User $user): bool
    {
        return $user->isAdmin();
    }
}
