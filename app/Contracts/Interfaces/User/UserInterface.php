<?php

namespace App\Contracts\Interfaces\User;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\GetWhereInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use Illuminate\Http\Request;
use App\Models\User;

interface UserInterface extends StoreInterface, UpdatePasswordInterface, UpdateInterface, DeleteInterface, ShowInterface, GetWhereInterface
{
    // custom query for data
    public function customQuery(Request $request): mixed;
    public function getWhereData(array $data): mixed;
    public function findByPhone(string $phone): ?User;
    public function verifyAndDelete(string $password): bool;
    public function getAll(int $perPage = 10, ?string $search = null);
    public function markPhoneAsVerified(string $userId): bool;
}
