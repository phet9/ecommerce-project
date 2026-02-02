<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(): Response|BinaryFileResponse
    {
        $path = public_path('admin/dist/index.html');

        abort_unless(is_file($path), 404);

        return response()->file($path);
    }

    public function distHtml(string $path): Response
    {
        $normalized = str_replace(['\\', "\0"], ['/', ''], $path);

        if (!Str::endsWith($normalized, '.html')) {
            abort(404);
        }

        $base = public_path('admin/dist');
        $fullPath = realpath($base.'/'.$normalized);

        if ($fullPath === false || !Str::startsWith($fullPath, realpath($base)) || !is_file($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath);
    }
}
