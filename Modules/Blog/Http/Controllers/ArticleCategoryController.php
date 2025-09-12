<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Modules\Blog\Http\Requests\StoreArticleCategoryRequest;
use Modules\Blog\Http\Requests\UpdateArticleCategoryRequest;

use Modules\Blog\Interfaces\ArticleCategoryServiceInterface;
use Modules\Blog\DataTables\ArticleCategoryDataTable;

class ArticleCategoryController extends Controller
{
    protected ArticleCategoryServiceInterface $service;

    public function __construct(ArticleCategoryServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('article-category.view');
        return view('blog::category.index');
    }

    public function dataTable(ArticleCategoryDataTable $dataTable)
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
                        'route' => safe_route('article-category.edit', $row->slug),
                        'title' => 'Edit Pengguna '.$row->username,
                        'class' => 'btn-secondary',
                        'permission' => 'Article Category Update',
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('article-category.destroy', $row->slug),
                        'title' => 'Hapus Pengguna '.$row->username,
                        'class' => 'btn-danger',
                        'permission' => 'Article Category Delete'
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
        Gate::authorize('article-category.create');
        return view('blog::category.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreArticleCategoryRequest $request
     * @return Renderable
     */
    public function store(StoreArticleCategoryRequest $request)
    {
        Gate::authorize('article-category.create');
        $this->service->create($request->validated());
        return redirect()->route('article-category.index')->with('success','Berhasil menambahkan Artikel Kategori baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('blog::category.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('article-category.update');
        $category = $this->service->find($id);
        return view('blog::category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateArticleCategoryRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateArticleCategoryRequest $request, $id)
    {
        Gate::authorize('article-category.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('article-category.index')->with('success','Berhasil merubah Artikel Kategori');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('article-category.delete');
        $this->service->delete($id);
        return redirect()->route('article-category.index')->with('success','Berhasil menghapus Artikel Kategori');
    }
}
