<?php

namespace App\Services;

use App\Models\Department;

class MessageRouter
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function detectDepartment(string $message): string
    {
        $departments = Department::all();

        $message = strtolower($message);

        foreach ($departments as $department) {
            foreach ($department->keywords as $keyword) {
                if (str_contains($message, $keyword)) {
                    return $department->slug;
                }
            }
        }

        return 'general';
    }
}
