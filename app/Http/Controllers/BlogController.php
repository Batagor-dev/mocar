<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Modules\Blog\Interfaces\ArticleServiceInterface;

class BlogController extends Controller
{
    protected ArticleServiceInterface $articleService;
    public function __construct(ArticleServiceInterface $articleService)
    {
        $this->articleService = $articleService;
    }

    public function index(Request $request)
    {
        $query  = $this->articleService->query()->where('status','Published');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('keywords', 'like', "%{$search}%");
            });

        }

        // Ambil hasil query dengan pagination
        $perPage = $request->input('per_page', 6); // default 6
        $articles = $query->paginate($perPage)->appends($request->all());

        return view('frontend.blog',compact('articles'));
    }

    public function show($id)
    {
        $article = $this->articleService->articleWithAuthor($id);
        return view('frontend.blog-detail',compact('article'));
    }
}
