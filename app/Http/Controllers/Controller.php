<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

$posts = Post::with('tags')->withCount('comments')->get();

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
$posts = Post::whereHas('tags', fn($q) => $q->where('name', $tagName))->get();