<?php

namespace App\Contracts;

use App\Models\Workshop;
use App\Models\User;
use Illuminate\Support\Collection;

interface WorkshopServiceInterface
{
    /**
     * Get all workshops with user enrollment status for the dashboard.
     *
     * @param User $user
     * @return Collection
     */
    public function getWorkshopsForDashboard(User $user): Collection;

    /**
     * Get all workshops for the admin index.
     * 
     * @return Collection
     */
    public function getAllWorkshopsWithCount(): Collection;

    /**
     * Create a new workshop.
     *
     * @param array $data
     * @return Workshop
     */
    public function createWorkshop(array $data): Workshop;

    /**
     * Update an existing workshop.
     *
     * @param Workshop $workshop
     * @param array $data
     * @return bool
     */
    public function updateWorkshop(Workshop $workshop, array $data): bool;

    /**
     * Delete a workshop.
     *
     * @param Workshop $workshop
     * @return bool|null
     */
    public function deleteWorkshop(Workshop $workshop): ?bool;
}
