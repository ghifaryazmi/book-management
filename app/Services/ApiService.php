<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiService
{
    protected string $baseUrl;

    public function __construct(protected ?InternalApiDispatcher $internalDispatcher = null)
    {
        $this->baseUrl = rtrim(config('app.url'), '/') . '/api';
        if ($this->internalDispatcher === null && config('app.api_use_internal', true)) {
            $this->internalDispatcher = app(InternalApiDispatcher::class);
        }
    }

    public function getToken(): ?string
    {
        return Session::get('api_token');
    }

    public function setToken(string $token): void
    {
        Session::put('api_token', $token);
    }

    public function clearToken(): void
    {
        Session::forget('api_token');
    }

    public function isAuthenticated(): bool
    {
        return (bool) $this->getToken();
    }

    /**
     * True when the API returned 401 or internal dispatcher returned Unauthenticated (e.g. expired token).
     */
    public function isUnauthorizedResult(array $result): bool
    {
        if (!empty($result['unauthorized'])) {
            return true;
        }
        if (isset($result['response']) && $result['response'] && method_exists($result['response'], 'status')) {
            return $result['response']->status() === 401;
        }
        return false;
    }

    /**
     * If result is 401/Unauthenticated: clear token and return redirect to login for use in views/Livewire.
     */
    public function redirectIfUnauthorized(array $result): ?\Illuminate\Http\RedirectResponse
    {
        if (!$this->isUnauthorizedResult($result)) {
            return null;
        }
        $this->clearToken();
        return redirect()->route('login');
    }

    /**
     * @return array{response: \Illuminate\Http\Client\Response|null, data: mixed, status: bool, message: string, errors: array|null, unauthorized?: bool}
     */
    public function request(string $method, string $uri, array $data = []): array
    {
        $token = $this->getToken();
        if (!$token) {
            return [
                'response' => null,
                'data' => null,
                'status' => false,
                'message' => 'Unauthenticated',
                'errors' => null,
                'unauthorized' => true,
            ];
        }

        if (config('app.api_use_internal', true) && $this->internalDispatcher) {
            return $this->internalDispatcher->dispatch($token, $method, $uri, $data);
        }

        $url = $this->baseUrl . '/' . ltrim($uri, '/');
        $timeout = (int) config('app.api_timeout', 10);
        $request = Http::withToken($token)->acceptJson()->timeout($timeout);

        $response = match (strtoupper($method)) {
            'GET' => $request->get($url, $data),
            'POST' => $request->post($url, $data),
            'PUT', 'PATCH' => $request->put($url, $data),
            'DELETE' => $request->delete($url),
            default => $request->get($url, $data),
        };

        $body = $response->json() ?? [];
        $status = (bool) ($body['status'] ?? false);
        $message = $body['message'] ?? ($response->successful() ? 'Success' : 'Error');
        $payload = $body['data'] ?? null;
        $unauthorized = $response->status() === 401;

        return [
            'response' => $response,
            'data' => $payload,
            'status' => $status,
            'message' => $message,
            'errors' => $body['errors'] ?? null,
            'unauthorized' => $unauthorized,
        ];
    }

    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, $query);
    }

    public function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, $data);
    }

    public function put(string $uri, array $data = []): array
    {
        return $this->request('PUT', $uri, $data);
    }

    public function delete(string $uri): array
    {
        return $this->request('DELETE', $uri);
    }

    /**
     * Make a request without sending a token (for login/register).
     * @return array{response: \Illuminate\Http\Client\Response|null, data: mixed, status: bool, message: string, errors: array|null}
     */
    public function postGuest(string $uri, array $data = []): array
    {
        $uri = ltrim($uri, '/');
        if (config('app.api_use_internal', true) && $this->internalDispatcher) {
            $authUris = ['auth/login', 'auth/register'];
            if (in_array($uri, $authUris, true)) {
                return $this->internalDispatcher->dispatchGuest('POST', $uri, $data);
            }
        }

        $url = $this->baseUrl . '/' . $uri;
        $timeout = (int) config('app.api_timeout', 10);
        $response = Http::acceptJson()->timeout($timeout)->post($url, $data);
        $body = $response->json() ?? [];
        $status = (bool) ($body['status'] ?? false);
        $message = $body['message'] ?? ($response->successful() ? 'Success' : 'Error');
        $payload = $body['data'] ?? null;

        return [
            'response' => $response,
            'data' => $payload,
            'status' => $status,
            'message' => $message,
            'errors' => $body['errors'] ?? null,
        ];
    }
}
