<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Modules\Blog\Http\Requests\StoreArticleTagRequest;
use Modules\Blog\Http\Requests\UpdateArticleTagRequest;

use Modules\Blog\Interfaces\ArticleTagServiceInterface;
use Modules\Blog\DataTables\ArticleTagDataTable;

class ArticleTagController extends Controller
{
    protected ArticleTagServiceInterface $service;

    public function __construct(ArticleTagServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('article-tag.view');
        return view('blog::tag.index');
    }

    public function dataTable(ArticleTagDataTable $dataTable)
    {
        return $dataTable
                ->addColumn('action', function ($row) {
                    return $this->action($row);
                })
                ->editColumn('created_at', function ($row) {
                    return to_id_time($row->created_at);
                })
                ->editColumn('updated_at', function ($row) {
                    return to_id_time($row->updated_at);
                })
                ->make();
    }

    private function action($row): string
    {
        return view('partials.table-action', [
            'user'      => $row,
            'link'      => [
                'GET'   => [
                    [
                        'icon'  => 'edit',
                        'route' => safe_route('article-tag.edit', $row->slug),
                        'title' => 'Edit Pengguna '.$row->username,
                        'class' => 'btn-secondary',
                        'permission' => 'Article Tag Update',
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('article-tag.destroy', $row->slug),
                        'title' => 'Hapus Pengguna '.$row->username,
                        'class' => 'btn-danger',
                        'permission' => 'Article Tag Delete'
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
        Gate::authorize('article-tag.create');
        return view('blog::tag.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreArticleTagRequest $request
     * @return Renderable
     */
    public function store(StoreArticleTagRequest $request)
    {
        Gate::authorize('article-tag.create');
        $this->service->create($request->validated());
        return redirect()->route('article-tag.index')->with('success','Berhasil menambahkan Artikel Tag baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('blog::tag.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('article-tag.update');
        $tag = $this->service->find($id);
        return view('blog::tag.edit',compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateArticleTagRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateArticleTagRequest $request, $id)
    {
        Gate::authorize('article-tag.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('article-tag.index')->with('success','Berhasil merubah Artikel Tag');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('article-tag.delete');
        $this->service->delete($id);
        return redirect()->route('article-tag.index')->with('success','Berhasil menghapus Artikel Tag');
    }
}
