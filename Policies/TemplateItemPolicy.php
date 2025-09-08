<?php

namespace Modules\Plugins\TemplateModule\Policies;

use App\Models\User;
use Modules\Plugins\TemplateModule\Models\TemplateItem;

class TemplateItemPolicy
{
    /**
     * Determine whether the user can view any template items.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('template.read');
    }

    /**
     * Determine whether the user can view the template item.
     */
    public function view(User $user, TemplateItem $templateItem): bool
    {
        // Users can view items assigned to them or if they have read permission
        return $user->hasPermission('template.read') || 
               $templateItem->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can create template items.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('template.create');
    }

    /**
     * Determine whether the user can update the template item.
     */
    public function update(User $user, TemplateItem $templateItem): bool
    {
        // Users can update items assigned to them or if they have update permission
        return $user->hasPermission('template.update') || 
               $templateItem->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can delete the template item.
     */
    public function delete(User $user, TemplateItem $templateItem): bool
    {
        // Only users with delete permission can delete items
        return $user->hasPermission('template.delete') && 
               $templateItem->canBeDeleted();
    }

    /**
     * Determine whether the user can restore the template item.
     */
    public function restore(User $user, TemplateItem $templateItem): bool
    {
        return $user->hasPermission('template.update');
    }

    /**
     * Determine whether the user can permanently delete the template item.
     */
    public function forceDelete(User $user, TemplateItem $templateItem): bool
    {
        return $user->hasPermission('template.delete') && 
               $user->hasRole('admin');
    }

    /**
     * Determine whether the user can export template items.
     */
    public function export(User $user): bool
    {
        return $user->hasPermission('template.export');
    }

    /**
     * Determine whether the user can assign template items.
     */
    public function assign(User $user, TemplateItem $templateItem): bool
    {
        return $user->hasPermission('template.update') || 
               $user->hasRole('manager');
    }
}
