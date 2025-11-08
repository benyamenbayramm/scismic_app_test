<?php

namespace App\Http\Repositories;

use App\Http\Repositories\Contracts\PostingRepositoryInterface;
use App\Models\Posting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PostingRepository implements PostingRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Posting::query()->latest()->paginate($perPage);
    }

    public function find(int $id): ?Posting
    {
        return Posting::find($id);
    }

    public function create(array $data): Posting
    {
        return Posting::create($data);
    }

    public function update(Posting $Posting, array $data): Posting
    {
        $Posting->update($data);

        return $Posting;
    }

    public function delete(Posting $Posting): void
    {
        $Posting->delete();
    }
}
