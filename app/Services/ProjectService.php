<?php

namespace App\Services;

use App\Models\Project;

class ProjectService
{
    private function getUser(): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return $user = auth()->user();
    }

    public function getProjectsForUser()
    {
        return Project::where('user_id', $this->getUser()->id)
            ->with('client')
            ->get();
    }

    public function createProject($data)
    {
        $projectData = array_merge($data, [
            'user_id' => auth()->id(),
        ]);

        return Project::query()->create($projectData);
    }

}
