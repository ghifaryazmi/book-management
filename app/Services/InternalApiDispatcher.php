<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthorRepositoryInterface;
use App\Repositories\Interfaces\BookRepositoryInterface;
use App\Models\User;
use App\Repositories\Interfaces\PublisherRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * Dispatches API-like calls internally (no HTTP) to avoid same-app request deadlock.
 * Returns the same array shape as ApiService::request().
 */
class InternalApiDispatcher
{
    protected ?string $currentToken = null;

    public function __construct(
        protected AuthorRepositoryInterface $authorRepo,
        protected PublisherRepositoryInterface $publisherRepo,
        protected BookRepositoryInterface $bookRepo,
    ) {
    }

    /**
     * @return array{response: null, data: mixed, status: bool, message: string, errors: array|null}
     */
    public function dispatch(string $token, string $method, string $uri, array $data = []): array
    {
        $this->currentToken = $token;

        try {
            $user = JWTAuth::setToken($token)->authenticate();
        } catch (\Throwable $e) {
            return [
                'response' => null,
                'data' => null,
                'status' => false,
                'message' => 'Unauthenticated',
                'errors' => null,
                'unauthorized' => true,
            ];
        }

        if (!$user) {
            return [
                'response' => null,
                'data' => null,
                'status' => false,
                'message' => 'Unauthenticated',
                'errors' => null,
                'unauthorized' => true,
            ];
        }

        // Ensure Auth::guard('api')->user() works downstream.
        Auth::guard('api')->setUser($user);

        $method = strtoupper($method);
        $parts = explode('/', trim($uri, '/'));
        $resource = $parts[0] ?? '';
        $id = isset($parts[1]) && is_numeric($parts[1]) ? (int) $parts[1] : null;

        try {
            return match ($resource) {
                'authors' => $this->authors($method, $id, $data),
                'publishers' => $this->publishers($method, $id, $data),
                'books' => $this->books($method, $id, $data),
                'auth' => $this->auth($method, $parts[1] ?? '', $data),
                default => ['response' => null, 'data' => null, 'status' => false, 'message' => 'Not found', 'errors' => null],
            };
        } catch (\Throwable $e) {
            return [
                'response' => null,
                'data' => null,
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => null,
            ];
        }
    }

    private function authors(string $method, ?int $id, array $data): array
    {
        if ($method === 'GET' && $id === null) {
            $page = (int) ($data['page'] ?? 1);
            \Illuminate\Pagination\Paginator::currentPageResolver(fn () => $page);
            $paginated = $this->authorRepo->all(
                array_filter(['search' => $data['search'] ?? '']),
                $data['sort_by'] ?? 'id',
                $data['sort_dir'] ?? 'asc',
                (int) ($data['per_page'] ?? 15)
            );
            return ['response' => null, 'data' => $paginated->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'GET' && $id !== null) {
            $item = $this->authorRepo->find($id);
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'POST') {
            $rules = ['name' => 'required|string|max:255', 'email' => 'nullable|email|max:255|unique:authors,email', 'bio' => 'nullable|string', 'birth_date' => 'nullable|date'];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->authorRepo->create($v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Author created', 'errors' => null];
        }
        if (($method === 'PUT' || $method === 'PATCH') && $id !== null) {
            $rules = ['name' => 'sometimes|string|max:255', 'email' => 'nullable|email|max:255|unique:authors,email,' . $id, 'bio' => 'nullable|string', 'birth_date' => 'nullable|date'];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->authorRepo->update($id, $v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Author updated', 'errors' => null];
        }
        if ($method === 'DELETE' && $id !== null) {
            $this->authorRepo->delete($id);
            return ['response' => null, 'data' => null, 'status' => true, 'message' => 'Author deleted', 'errors' => null];
        }
        return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Method not allowed', 'errors' => null];
    }

    private function publishers(string $method, ?int $id, array $data): array
    {
        if ($method === 'GET' && $id === null) {
            $page = (int) ($data['page'] ?? 1);
            \Illuminate\Pagination\Paginator::currentPageResolver(fn () => $page);
            $paginated = $this->publisherRepo->all(
                array_filter(['search' => $data['search'] ?? '']),
                $data['sort_by'] ?? 'id',
                $data['sort_dir'] ?? 'asc',
                (int) ($data['per_page'] ?? 15)
            );
            return ['response' => null, 'data' => $paginated->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'GET' && $id !== null) {
            $item = $this->publisherRepo->find($id);
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'POST') {
            $rules = ['name' => 'required|string|max:255', 'email' => 'nullable|email|max:255', 'phone' => 'nullable|string|max:50', 'address' => 'nullable|string'];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->publisherRepo->create($v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Publisher created', 'errors' => null];
        }
        if (($method === 'PUT' || $method === 'PATCH') && $id !== null) {
            $rules = ['name' => 'sometimes|string|max:255', 'email' => 'nullable|email|max:255', 'phone' => 'nullable|string|max:50', 'address' => 'nullable|string'];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->publisherRepo->update($id, $v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Publisher updated', 'errors' => null];
        }
        if ($method === 'DELETE' && $id !== null) {
            $this->publisherRepo->delete($id);
            return ['response' => null, 'data' => null, 'status' => true, 'message' => 'Publisher deleted', 'errors' => null];
        }
        return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Method not allowed', 'errors' => null];
    }

    private function books(string $method, ?int $id, array $data): array
    {
        if ($method === 'GET' && $id === null) {
            $page = (int) ($data['page'] ?? 1);
            \Illuminate\Pagination\Paginator::currentPageResolver(fn () => $page);
            $paginated = $this->bookRepo->all(
                array_filter([
                    'search' => $data['search'] ?? '',
                    'author_id' => $data['author_id'] ?? null,
                    'publisher_id' => $data['publisher_id'] ?? null,
                ]),
                $data['sort_by'] ?? 'id',
                $data['sort_dir'] ?? 'asc',
                (int) ($data['per_page'] ?? 15)
            );
            return ['response' => null, 'data' => $paginated->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'GET' && $id !== null) {
            $item = $this->bookRepo->find($id);
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        if ($method === 'POST') {
            $rules = [
                'title' => 'required|string|max:255',
                'isbn' => 'required|string|max:20|unique:books,isbn',
                'description' => 'nullable|string',
                'published_at' => 'nullable|date',
                'price' => 'nullable|numeric|min:0',
                'stock' => 'nullable|integer|min:0',
                'author_id' => 'required|exists:authors,id',
                'publisher_id' => 'required|exists:publishers,id',
            ];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->bookRepo->create($v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Book created', 'errors' => null];
        }
        if (($method === 'PUT' || $method === 'PATCH') && $id !== null) {
            $rules = [
                'title' => 'sometimes|string|max:255',
                'isbn' => 'sometimes|string|max:20|unique:books,isbn,' . $id,
                'description' => 'nullable|string',
                'published_at' => 'nullable|date',
                'price' => 'nullable|numeric|min:0',
                'stock' => 'nullable|integer|min:0',
                'author_id' => 'sometimes|exists:authors,id',
                'publisher_id' => 'sometimes|exists:publishers,id',
            ];
            $v = Validator::make($data, $rules);
            if ($v->fails()) {
                return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
            }
            $item = $this->bookRepo->update($id, $v->validated());
            return ['response' => null, 'data' => $item->toArray(), 'status' => true, 'message' => 'Book updated', 'errors' => null];
        }
        if ($method === 'DELETE' && $id !== null) {
            $this->bookRepo->delete($id);
            return ['response' => null, 'data' => null, 'status' => true, 'message' => 'Book deleted', 'errors' => null];
        }
        return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Method not allowed', 'errors' => null];
    }

    private function auth(string $method, string $action, array $data): array
    {
        if ($action === 'logout' && ($method === 'POST' || $method === 'GET')) {
            if ($this->currentToken) {
                JWTAuth::setToken($this->currentToken)->invalidate(true);
            }
            return ['response' => null, 'data' => null, 'status' => true, 'message' => 'Logged out successfully', 'errors' => null];
        }
        if ($action === 'me' && $method === 'GET') {
            $user = Auth::guard('api')->user();
            return ['response' => null, 'data' => $user ? $user->toArray() : null, 'status' => true, 'message' => 'Success', 'errors' => null];
        }
        return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Not found', 'errors' => null];
    }

    /**
     * Handle guest (no token) auth: login and register. Avoids HTTP call to self.
     * @return array{response: null, data: mixed, status: bool, message: string, errors: array|null}
     */
    public function dispatchGuest(string $method, string $uri, array $data = []): array
    {
        if (strtoupper($method) !== 'POST') {
            return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Method not allowed', 'errors' => null];
        }
        $parts = explode('/', trim($uri, '/'));
        if (($parts[0] ?? '') !== 'auth') {
            return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Not found', 'errors' => null];
        }
        $action = $parts[1] ?? '';
        if ($action === 'login') {
            return $this->guestLogin($data);
        }
        if ($action === 'register') {
            return $this->guestRegister($data);
        }
        return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Not found', 'errors' => null];
    }

    private function guestLogin(array $data): array
    {
        $v = Validator::make($data, ['email' => 'required|email', 'password' => 'required']);
        if ($v->fails()) {
            return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
        }
        $token = Auth::guard('api')->attempt($v->validated());
        if (!$token) {
            return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Invalid credentials', 'errors' => null];
        }
        return [
            'response' => null,
            'data' => $this->tokenData($token),
            'status' => true,
            'message' => 'Login successful',
            'errors' => null,
        ];
    }

    private function guestRegister(array $data): array
    {
        $v = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        if ($v->fails()) {
            return ['response' => null, 'data' => null, 'status' => false, 'message' => 'Validation failed', 'errors' => $v->errors()->toArray()];
        }
        $user = User::create($v->validated());
        $token = Auth::guard('api')->login($user);
        return [
            'response' => null,
            'data' => $this->tokenData($token),
            'status' => true,
            'message' => 'User registered successfully',
            'errors' => null,
        ];
    }

    private function tokenData(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ];
    }
}
