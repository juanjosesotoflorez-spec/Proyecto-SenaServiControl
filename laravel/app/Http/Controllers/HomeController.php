<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function asset(string $folder, string $file): BinaryFileResponse
    {
        abort_unless(\in_array($folder, ['css', 'js', 'imagenes'], true), 404);

        $root = realpath(base_path('../'.$folder));
        abort_unless(\is_string($root), 404);

        $path = realpath($root.DIRECTORY_SEPARATOR.$file);
        abort_unless(\is_string($path), 404);
        abort_unless(str_starts_with($path, $root.DIRECTORY_SEPARATOR), 404);
        abort_unless(is_file($path), 404);

        $mime = match (pathinfo($path, PATHINFO_EXTENSION)) {
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };

        return response()->file($path, ['Content-Type' => $mime]);
    }
}
