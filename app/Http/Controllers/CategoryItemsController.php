<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CategoryItemsController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');
    }

    public function index()
    {
        return view('category_items.index.index');
    }

    public function singleView($kode)
    {
        $data['data'] = CategoryItem::with('masterItems')
            ->where('kode', $kode)
            ->firstOrFail();

        return view('category_items.single.index', $data);
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = CategoryItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('kode', 'nama')->orderBy('id')->get();
        return response()->json(['data' => $data_search]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = CategoryItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('category_items.form.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {

        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:category_items,nama,' . $id,
            ],
        ]);



        if ($method == 'new') {
            $data_item = new CategoryItem;
            $kode = CategoryItem::orderBy('id', 'DESC')->first();
            $kode = $kode ? $kode->id + 1 : 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = CategoryItem::findorFail($id);
            $kode = $data_item->kode;
        }
        $data_item->kode = $kode;

        $data_item->nama = $request->nama;
        $data_item->save();

        return redirect('category-items');
    }

    public function delete($id)
    {
        $data_item = CategoryItem::findorFail($id);
        $data_item->delete();

        return redirect('category-items');
    }

    public function exportPDF($kode)
    {

        $data['data'] = CategoryItem::with('masterItems')
            ->where('kode', $kode)
            ->firstOrFail();

        $pdf = Pdf::loadView('category_items.pdf.single', $data);
        return $pdf->download('category_item_' . $kode . '.pdf');
    }
}
