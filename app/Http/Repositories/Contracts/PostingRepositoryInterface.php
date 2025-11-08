<?php

namespace App\Http\Repositories\Contracts;

use App\Models\Posting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PostingRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Posting;

    public function create(array $data): Posting;

    public function update(Posting $Posting, array $data): Posting;

    public function delete(Posting $Posting): void;
}
