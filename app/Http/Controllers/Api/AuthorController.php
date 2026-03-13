<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Author\StoreAuthorRequest;
use App\Http\Requests\Author\UpdateAuthorRequest;
use App\Repositories\Interfaces\AuthorRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Authors", description="Author CRUD endpoints")
 */
class AuthorController extends BaseController
{
    public function __construct(protected AuthorRepositoryInterface $repo)
    {
    }

    /**
     * @OA\Get(
     *   path="/api/authors",
     *   tags={"Authors"},
     *   summary="List authors with pagination, filtering, sorting",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="search",in="query",required=false,@OA\Schema(type="string")),
     *   @OA\Parameter(name="sort_by",in="query",required=false,@OA\Schema(type="string",default="id")),
     *   @OA\Parameter(name="sort_dir",in="query",required=false,@OA\Schema(type="string",default="asc")),
     *   @OA\Parameter(name="per_page",in="query",required=false,@OA\Schema(type="integer",default=15)),
     *   @OA\Response(response=200, description="Paginated authors list"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->repo->all(
            $request->only(['search']),
            $request->get('sort_by', 'id'),
            $request->get('sort_dir', 'asc'),
            $request->get('per_page', 15)
        );
        return $this->success($data);
    }

    /**
     * @OA\Post(
     *   path="/api/authors",
     *   tags={"Authors"},
     *   summary="Create an author",
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     required={"name"},
     *     @OA\Property(property="name",type="string"),
     *     @OA\Property(property="email",type="string"),
     *     @OA\Property(property="bio",type="string"),
     *     @OA\Property(property="birth_date",type="string",format="date")
     *   )),
     *   @OA\Response(response=201, description="Author created"),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $author = $this->repo->create($request->validated());
        return $this->success($author, 'Author created', 201);
    }

    /**
     * @OA\Get(
     *   path="/api/authors/{id}",
     *   tags={"Authors"},
     *   summary="Get an author by ID",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Author detail"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        return $this->success($this->repo->find($id));
    }

    /**
     * @OA\Put(
     *   path="/api/authors/{id}",
     *   tags={"Authors"},
     *   summary="Update an author",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     @OA\Property(property="name",type="string"),
     *     @OA\Property(property="email",type="string"),
     *     @OA\Property(property="bio",type="string"),
     *     @OA\Property(property="birth_date",type="string",format="date")
     *   )),
     *   @OA\Response(response=200, description="Author updated"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(UpdateAuthorRequest $request, int $id): JsonResponse
    {
        $author = $this->repo->update($id, $request->validated());
        return $this->success($author, 'Author updated');
    }

    /**
     * @OA\Delete(
     *   path="/api/authors/{id}",
     *   tags={"Authors"},
     *   summary="Delete an author",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Author deleted"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repo->delete($id);
        return $this->success(null, 'Author deleted');
    }
}