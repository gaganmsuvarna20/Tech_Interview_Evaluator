<?php

namespace App\Policies;

use App\Models\User;
use App\Models\EvaluationSession;

class EvaluationSessionPolicy
{
    /**
     * Determine if the user can view the model.
     */
    public function view(User $user, EvaluationSession $evaluation): bool
    {
        // Allow if:
        // 1. User created the evaluation (by ID or string)
        // 2. User is admin
        // 3. No specific user is set (demo/test data)
        $userCreated = (string)$user->id === (string)$evaluation->created_by;
        $isAdmin = isset($user->is_admin) && $user->is_admin === true;
        $isTestData = $evaluation->user_id === null || $evaluation->user_id === 0;
        
        return $userCreated || $isAdmin || $isTestData;
    }

    /**
     * Determine if the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the model.
     */
    public function update(User $user, EvaluationSession $evaluation): bool
    {
        return $user->id === $evaluation->created_by || $user->is_admin === true;
    }

    /**
     * Determine if the user can delete the model.
     */
    public function delete(User $user, EvaluationSession $evaluation): bool
    {
        return $user->id === $evaluation->created_by || $user->is_admin === true;
    }
}
