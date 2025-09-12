<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Modules\Blog\Http\Requests\StoreArticleRequest;
use Modules\Blog\Http\Requests\UpdateArticleRequest;

use Modules\Blog\Interfaces\ArticleServiceInterface;
use Modules\Blog\DataTables\ArticleDataTable;

class ArticleController extends Controller
{
    protected ArticleServiceInterface $service;

    public function __construct(ArticleServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('article.view');
        return view('blog::article.index');
    }

    public function dataTable(ArticleDataTable $dataTable)
    {
        return $dataTable
                ->addColumn('action', function ($row) {
                    return $this->action($row);
                })
                ->editColumn('thumbnail', function($row){
                    return $this->image($row->thumbnail);
                })
                ->editColumn('published_at', function ($row) {
                    return to_id_time($row->published_at);
                })
                ->editColumn('created_at', function ($row) {
                    return to_id_time($row->created_at);
                })
                ->editColumn('updated_at', function ($row) {
                    return to_id_time($row->updated_at);
                })
                ->make();
    }

    private function image($thumbnail): string
    {
        return view('partials.image',[
            'width' => '150px',
            'class' => 'img-thumb img-fluid',
            'value' => assetx('storage',$thumbnail['small']),
        ])->render();
    }

    private function action($row): string
    {
        return view('partials.table-action', [
            'user'      => $row,
            'link'      => [
                'GET'   => [
                    [
                        'icon'  => 'eye',
                        'route' => safe_route('article.detail', $row->slug),
                        'title' => 'Detail Pengguna '.$row->username,
                        'class' => 'btn-success',
                    ],
                    [
                        'icon'  => 'edit',
                        'route' => safe_route('article.edit', $row->slug),
                        'title' => 'Edit Pengguna '.$row->username,
                        'class' => 'btn-secondary',
                        'permission' => 'Article Update',
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('article.destroy', $row->slug),
                        'title' => 'Hapus Pengguna '.$row->username,
                        'class' => 'btn-danger',
                        'permission' => 'Article Delete'
                    ]
                ],
                'PATCH' => [
                    [
                        'route' => safe_route('article.status',$row->slug),
                        'title' => 'Status Pengguna '.$row->username,
                        'permission'    => 'Article Update',
                        'options' => [
                            ['label' => 'Draft', 'value' => 'Draft'],
                            ['label' => 'Published', 'value' => 'Published'],
                            ['label' => 'Archived', 'value' => 'Archived'],
                        ],
                        'selected' => $row->status,
                    ]
                ]
            ]
        ])->render();
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        Gate::authorize('article.create');
        return view('blog::article.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreArticleRequest $request
     * @return Renderable
     */
    public function store(StoreArticleRequest $request)
    {
        Gate::authorize('article.create');
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $this->service->create($request->validated());
        return redirect()->route('article.index')->with('success','Berhasil menambahkan Artikel baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $article = $this->service->articleWithAuthor($id);
        return view('blog::article.show',compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('article.update');
        $article = $this->service->find($id);
        return view('blog::article.edit',compact('article'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateArticleRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateArticleRequest $request, $id)
    {
        Gate::authorize('article.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('article.index')->with('success','Berhasil merubah Artikel');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('article.delete');
        $this->service->delete($id);
        return redirect()->route('article.index')->with('success','Berhasil menghapus Artikel');
    }

    public function categories(Request $request)
    {
        return response()->json(
            $this->service->findCategory($request->except(['_token'])),
            200
        );
    }

    public function tags(Request $request)
    {
        return response()->json(
            $this->service->findTag($request->except(['_token'])),
            200
        );
    }

    public function status(Request $request, $id)
    {
        Gate::authorize('article.update');
        $this->service->update($id, $request->except('_token','_method'));
        return redirect()->route('article.index')->with('success','Artikel berhasil di '.$request->status);
    }
}
