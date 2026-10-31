<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $edit_id = $request->input('edit_id', 0);

        // Ambil data level member untuk pilihan dropdown
        $levels = DB::table('tb_level_member')->orderBy('id_level', 'asc')->get();

        // Logika Data Form (Tambah atau Edit)
        if ($edit_id > 0) {
            $edit_data = Member::find($edit_id);
            if (!$edit_data) {
                $edit_data = [
                    'id' => 0, 'kode_member' => '', 'nama_lengkap' => '', 
                    'email' => '', 'no_telepon' => '', 'id_level' => 1, 'status' => 'Aktif'
                ];
            }
        } else {
            $total = Member::count();
            $edit_data = [
                'id' => 0,
                'kode_member' => "M-" . ($total + 1),
                'nama_lengkap' => '',
                'email' => '',
                'no_telepon' => '',
                'id_level' => 1,
                'status' => 'Aktif'
            ];
        }

        // Query pencarian & daftar member dengan JOIN ke tb_level_member
        $query = DB::table('member as p')
            ->join('tb_level_member as l', 'p.id_level', '=', 'l.id_level')
            ->select('p.*', 'l.nama_level');

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('p.nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('p.kode_member', 'LIKE', "%{$search}%")
                  ->orWhere('p.email', 'LIKE', "%{$search}%");
            });
        }

        $pelanggan = $query->orderBy('p.id', 'desc')->get();

        // Mengarahkan ke view member.index karena file ada di dalam folder views/member/index.blade.php
        return view('member.index', compact('pelanggan', 'levels', 'edit_data', 'edit_id', 'search'));
    }

    // Proses Simpan (Tambah Baru / Update Sekaligus)
    public function storeOrUpdate(Request $request)
    {
        $id = $request->input('id');

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_telepon' => 'required|string|max:20',
            'id_level' => 'required|integer',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        if ($id > 0) {
            // Update data
            Member::where('id', $id)->update([
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
                'id_level' => $request->id_level,
                'status' => $request->status,
            ]);
        } else {
            // Insert data baru
            Member::create([
                'kode_member' => $request->kode_member,
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
                'id_level' => $request->id_level,
                'status' => $request->status,
                'alamat' => '',
                'total_transaksi' => 0,
            ]);
        }

        return redirect()->route('member.index', ['pesan' => 'sukses']);
    }

    // Proses Hapus Langsung
    public function destroy($id)
    {
        Member::where('id', $id)->delete();
        return redirect()->route('member.index', ['pesan' => 'sukses']);
    }
}