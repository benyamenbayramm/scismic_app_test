<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\PostingRepository;
use App\Http\Requests\StorePostingRequest;
use App\Http\Requests\UpdatePostingRequest;
use App\Http\Resources\PostingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostingController extends Controller
{
    public function __construct(private PostingRepository $postings) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $data = $this->postings->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => PostingResource::collection($data),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $posting = $this->postings->find($id);
        if (! $posting) {
            return response()->json(['status' => 'error', 'message' => 'Posting not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => new PostingResource($posting)], 200);
    }

    public function store(StorePostingRequest $request): JsonResponse
    {
        $posting = $this->postings->create($request->validated());

        return response()->json(['status' => 'success', 'data' => new PostingResource($posting)], 201);
    }

    public function update(UpdatePostingRequest $request, int $id): JsonResponse
    {
        $posting = $this->postings->find($id);
        if (! $posting) {
            return response()->json(['status' => 'error', 'message' => 'Posting not found'], 404);
        }
        $posting = $this->postings->update($posting, $request->validated());

        return response()->json(['status' => 'success', 'data' => new PostingResource($posting)], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $posting = $this->postings->find($id);
        if (! $posting) {
            return response()->json(['status' => 'error', 'message' => 'Posting not found'], 404);
        }
        $this->postings->delete($posting);

        return response()->json(['status' => 'success', 'message' => 'Posting deleted'], 200);
    }
}
