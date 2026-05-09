<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');
    }
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        // Retrun juka category item yang dipilih
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query()
            ->with('categoryItems')
            ->when($kode, function ($query) use ($kode) {
                $query->where('kode', $kode);
            })
            ->when($nama, function ($query) use ($nama) {
                $query->where('nama', 'LIKE', "%{$nama}%");
            })
            ->when($hargamin, function ($query) use ($hargamin) {
                $query->where('harga_beli', '>=', $hargamin);
            })
            ->when($hargamax, function ($query) use ($hargamax) {
                $query->where('harga_beli', '<=', $hargamax);
            });

        $data_search = $data_search
            ->select(
                'id',
                "foto",
                'kode',
                'nama',
                'jenis',
                'harga_beli',
                'laba',
                'supplier'
            )
            ->orderBy('id')
            ->get();


        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        $categoryItems = CategoryItem::all();

        if ($method == 'new') {
            $item = new MasterItem();
        } else {
            $item = MasterItem::with('categoryItems')->find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['categoryItems'] = $categoryItems;


        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('categoryItems')->where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'harga_beli' => 'required|integer',
            'laba' => 'required|integer',
            'supplier' => 'required|string',
            'jenis' => 'required|string',

            'category_item_ids' => 'required|array|min:1',
            'category_item_ids.*' => 'integer|exists:category_items,id',

            'file' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('file');

        if ($method == 'new') {

            $data_item = new MasterItem;
            $lastId = MasterItem::max('id') + 1;
            $kode = str_pad($lastId, 5, '0', STR_PAD_LEFT);
        } else {

            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        // upload file
        if ($file) {

            $data_item->foto = $this->uploadFoto(
                $file,
                $kode,
                $data_item->foto
            );
        }

        $data_item->nama = $validated['nama'];
        $data_item->harga_beli = $validated['harga_beli'];
        $data_item->laba = $validated['laba'];
        $data_item->kode = $kode;
        $data_item->supplier = $validated['supplier'];
        $data_item->jenis = $validated['jenis'];

        $data_item->save();

        // many to many
        $data_item->categoryItems()->sync(
            $validated['category_item_ids']
        );

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);

        if ($item->foto) {

            $path = public_path(
                'uploads/' . $item->foto
            );

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $item->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);
        return $array[$random];
    }

    public function exportPDF()
    {
        $data['data'] = MasterItem::with('categoryItems')->get();
        $pdf = Pdf::loadView('master_items.pdf.list', $data);
        return $pdf->download('master_items.pdf');
    }

    private function uploadFoto($file, $kode, $oldFoto = null)
    {
        if ($oldFoto) {

            $oldFile = public_path('uploads/' . $oldFoto);

            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        $filename =
            $kode . '_' . time() . '.' .
            $file->getClientOriginalExtension();

        $file->move(
            public_path('uploads'),
            $filename
        );

        return $filename;
    }
}
