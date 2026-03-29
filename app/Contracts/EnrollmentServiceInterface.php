<?php

namespace App\Contracts;

use App\Models\Workshop;
use App\Models\User;

interface EnrollmentServiceInterface
{
    /**
     * Enroll a user into a workshop.
     * Throws an exception if capacity is full or already enrolled.
     *
     * @param Workshop $workshop
     * @param User $user
     * @return void
     * @throws \Exception
     */
    public function enrollUser(Workshop $workshop, User $user): void;

    /**
     * Cancel a user's enrollment from a workshop.
     *
     * @param Workshop $workshop
     * @param User $user
     * @return void
     */
    public function unenrollUser(Workshop $workshop, User $user): void;
}
