<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Publisher\StorePublisherRequest;
use App\Http\Requests\Publisher\UpdatePublisherRequest;
use App\Repositories\Interfaces\PublisherRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Publishers", description="Publisher CRUD endpoints")
 */
class PublisherController extends BaseController
{
    public function __construct(protected PublisherRepositoryInterface $repo)
    {
    }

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
     *   path="/api/publishers",
     *   tags={"Publishers"},
     *   summary="Create a publisher",
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     required={"name"},
     *     @OA\Property(property="name",type="string"),
     *     @OA\Property(property="email",type="string"),
     *     @OA\Property(property="phone",type="string"),
     *     @OA\Property(property="address",type="string")
     *   )),
     *   @OA\Response(response=201, description="Publisher created"),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StorePublisherRequest $request): JsonResponse
    {
        $publisher = $this->repo->create($request->validated());
        return $this->success($publisher, 'Publisher created', 201);
    }

    /**
     * @OA\Get(
     *   path="/api/publishers/{id}",
     *   tags={"Publishers"},
     *   summary="Get a publisher by ID",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Publisher detail"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        return $this->success($this->repo->find($id));
    }

    /**
     * @OA\Put(
     *   path="/api/publishers/{id}",
     *   tags={"Publishers"},
     *   summary="Update a publisher",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true,@OA\JsonContent(
     *     @OA\Property(property="name",type="string"),
     *     @OA\Property(property="email",type="string"),
     *     @OA\Property(property="phone",type="string"),
     *     @OA\Property(property="address",type="string")
     *   )),
     *   @OA\Response(response=200, description="Publisher updated"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(UpdatePublisherRequest $request, int $id): JsonResponse
    {
        $publisher = $this->repo->update($id, $request->validated());
        return $this->success($publisher, 'Publisher updated');
    }

    /**
     * @OA\Delete(
     *   path="/api/publishers/{id}",
     *   tags={"Publishers"},
     *   summary="Delete a publisher",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id",in="path",required=true,@OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Publisher deleted"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repo->delete($id);
        return $this->success(null, 'Publisher deleted');
    }
}