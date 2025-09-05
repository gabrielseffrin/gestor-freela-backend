<?php

namespace App\Services;

use App\Models\Client;

class ClientService
{
    private function getUser(): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return $user = auth()->user();
    }

    public function getClientsForUser(): \Illuminate\Database\Eloquent\Collection
    {
        return Client::where('user_id', $this->getUser()->id)
            ->with('user')
            ->get();
    }
}
