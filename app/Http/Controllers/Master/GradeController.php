<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\MasterGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.grade.index');
    }

    public function data()
    {
        $grade = MasterGrade::select('id', 'nama_grade', 'kode_grade', 'user_id', 'created_at');

        return DataTables::of($grade)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d-m-Y H:i') : '-';
            })
            ->addColumn('action', function ($grade) {
                return '
                    <div class="inline-flex rounded-md shadow-xs" role="group">
                        <button type="button" data-id="' . $grade->id . '"
                            class="edit-button inline-flex items-center px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-s-lg hover:bg-gray-100 hover:text-blue-700">
                            <svg class="w-4 h-4 text-gray-500 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                            </svg>
                            Edit
                        </button>
                        <button type="button" data-id="' . $grade->id . '"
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_grade' => 'required|string|max:10|unique:master_grade,kode_grade',
            'nama_grade' => 'required|string|max:100',
        ], [
            'kode_grade.required' => 'Kode grade wajib diisi.',
            'kode_grade.unique'   => 'Kode grade sudah digunakan.',
            'nama_grade.required' => 'Nama grade wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        MasterGrade::create([
            'kode_grade' => $request->kode_grade,
            'nama_grade' => $request->nama_grade,
            'user_id'     => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Grade berhasil ditambahkan.'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grade = MasterGrade::findOrFail($id);
        return response()->json($grade);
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
        $grade = MasterGrade::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_grade' => 'required|string|max:10|unique:master_grade,kode_grade,' . $grade->id,
            'nama_grade' => 'required|string|max:100',
        ], [
            'kode_grade.required' => 'Kode grade wajib diisi.',
            'kode_grade.unique'   => 'Kode grade sudah digunakan.',
            'nama_grade.required' => 'Nama grade wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $grade->update([
            'kode_grade' => $request->kode_grade,
            'nama_grade' => $request->nama_grade,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Grade berhasil diperbarui.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $grade = MasterGrade::findOrFail($id);
        $grade->delete();

        return response()->json([
            'success' => true,
            'message' => 'Grade berhasil dihapus.'
        ]);
    }
}
