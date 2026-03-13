<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Repositories\Interfaces\BookRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Books", description="Book CRUD endpoints")
 */
class BookController extends BaseController
{
    public function __construct(protected BookRepositoryInterface $repo)
    {
    }

    /**
     * @OA\Get(
     *   path="/api/books",
     *   tags={"Books"},
     *   summary="List books with pagination, filtering, sorting",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="search",in="query",required=false,@OA\Schema(type="string")),
     *   @OA\Parameter(name="author_id",in="query",required=false,@OA\Schema(type="integer")),
     *   @OA\Parameter(name="publisher_id",in="query",required=false,@OA\Schema(type="integer")),
     *   @OA\Parameter(name="sort_by",in="query",required=false,@OA\Schema(type="string",default="id")),
     *   @OA\Parameter(name="sort_dir",in="query",required=false,@OA\Schema(type="string",default="asc")),
     *   @OA\Parameter(name="per_page",in="query",required=false,@OA\Schema(type="integer",default=15)),
     *   @OA\Response(response=200, description="Paginated books list"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->repo->all(
            $request->only(['search', 'author_id', 'publisher_id']),
            $request->get('sort_by', 'id'),
            $request->get('sort_dir', 'asc'),
            $request->get('per_page', 15)
        );
        return $this->success($data);
    }

    /**
     * @OA\Post(
     *   path="/api/books",
     *   tags={"Books"},
     *   summary="Create a book",
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     required={"title","isbn","author_id","publisher_id"},
     *     @OA\Property(property="title",type="string"),
     *     @OA\Property(property="isbn",type="string"),
     *     @OA\Property(property="description",type="string"),
     *     @OA\Property(property="published_at",type="string",format="date"),
     *     @OA\Property(property="price",type="number"),
     *     @OA\Property(property="stock",type="integer"),
     *     @OA\Property(property="author_id",type="integer"),
     *     @OA\Property(property="publisher_id",type="integer")
     *   )),
     *   @OA\Response(response=201, description="Book created"),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = $this->repo->create($request->validated());
        return $this->success($book, 'Book created', 201);
    }

    /**
     * @OA\Get(
     *   path="/api/books/{id}",
     *   tags={"Books"},
     *   summary="Get a book by ID",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Book detail"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        return $this->success($this->repo->find($id));
    }

    /**
     * @OA\Put(
     *   path="/api/books/{id}",
     *   tags={"Books"},
     *   summary="Update a book",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     @OA\Property(property="title",type="string"),
     *     @OA\Property(property="isbn",type="string"),
     *     @OA\Property(property="description",type="string"),
     *     @OA\Property(property="published_at",type="string",format="date"),
     *     @OA\Property(property="price",type="number"),
     *     @OA\Property(property="stock",type="integer"),
     *     @OA\Property(property="author_id",type="integer"),
     *     @OA\Property(property="publisher_id",type="integer")
     *   )),
     *   @OA\Response(response=200, description="Book updated"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $book = $this->repo->update($id, $request->validated());
        return $this->success($book, 'Book updated');
    }

    /**
     * @OA\Delete(
     *   path="/api/books/{id}",
     *   tags={"Books"},
     *   summary="Delete a book",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Book deleted"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repo->delete($id);
        return $this->success(null, 'Book deleted');
    }
}