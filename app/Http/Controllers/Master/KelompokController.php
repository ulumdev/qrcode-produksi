<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\JenisVarietas;
use App\Models\Master\Kelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class KelompokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.kelompok.index');
    }

     public function data()
    {
        $kelompok = Kelompok::select('id', 'kode', 'nama', 'user_id', 'created_at');

        return DataTables::of($kelompok)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d-m-Y H:i') : '-';
            })
            ->addColumn('action', function ($kelompok) {
                return '
                    <div class="inline-flex rounded-md shadow-xs" role="group">
                        <button type="button" data-id="' . $kelompok->id . '"
                            class="edit-button inline-flex items-center px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-s-lg hover:bg-gray-100 hover:text-blue-700">
                            <svg class="w-4 h-4 text-gray-500 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                            </svg>
                            Edit
                        </button>
                        <button type="button" data-id="' . $kelompok->id . '"
                            class="delete-button inline-flex items-center px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 hover:text-red-600">
                            <svg class="w-4 h-4 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                            </svg>
                            Hapus
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:10|unique:master_kelompok_varietas,kode',
            'nama' => 'required|string|max:100',
        ], [
            'kode.required' => 'Kode Jenis Varietas wajib diisi.',
            'kode.unique'   => 'Kode Jenis Varietas sudah digunakan.',
            'nama.required' => 'Jenis Varietas wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        Kelompok::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'user_id'     => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jenis Varietas berhasil ditambahkan.'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        return response()->json($kelompok);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelompok = Kelompok::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:10|unique:master_kelompok_varietas,kode,' . $kelompok->id,
            'nama' => 'required|string|max:100',
        ], [
            'kode.required' => 'Kode jenis varietas wajib diisi.',
            'kode.unique'   => 'Kode jenis varietas sudah digunakan.',
            'nama.required' => 'Nama jenis varietas wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kelompok->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'kelompok_id' => $request->kelompok_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jenis Varietas berhasil diperbarui.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        $kelompok->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jenis kelompok berhasil dihapus.'
        ]);
    }

    public function getKelompok($id)
    {
        $varietas = JenisVarietas::with('kelompok')->find($id);
        if (!$varietas) {
            return response()->json(['error' => 'Varietas tidak ditemukan'], 404);
        }

        return response()->json([
            'id' => $varietas->kelompok->id ?? null,
            'nama' => $varietas->kelompok->nama ?? '-',
        ]);
    }
}
