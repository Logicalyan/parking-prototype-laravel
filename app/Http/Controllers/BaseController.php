<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as LaravelController;

class BaseController extends LaravelController
{
    use AuthorizesRequests, ValidatesRequests;

    // ─── Flash Responses ──────────────────────────────────────────────────────

    protected function successRedirect(string $route, string $message, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('success', $message);
    }

    protected function errorRedirect(string $route, string $message, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('error', $message);
    }

    protected function backWithSuccess(string $message): RedirectResponse
    {
        return back()->with('success', $message);
    }

    protected function backWithError(string $message): RedirectResponse
    {
        return back()->with('error', $message);
    }

    // ─── JSON Responses ───────────────────────────────────────────────────────

    protected function jsonSuccess(string $message, mixed $data = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function jsonError(string $message, mixed $errors = null, int $code = 422): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    // ─── Pagination Helper ────────────────────────────────────────────────────

    protected function perPage(int $default = 15): int
    {
        return (int) request('per_page', $default);
    }

    // ─── Role Gate ────────────────────────────────────────────────────────────

    protected function requireRole(string ...$roles): void
    {
        if (!in_array(auth()->user()?->role, $roles)) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }
}
