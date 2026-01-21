<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::where('status', '<>', 'diambil')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create(Request $request)
    {
        // return $request;

        // try {
            // DB::beginTransaction();

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
            'nohp' => $request->nohp,
            'jenkel' => $request->jenkel,
        ]);

        $pelanggan->save();

        $transaksi = Transaksi::create([
            'id_user' => auth()->user()->id,
            'id_pelanggan' => $pelanggan->id,
            'total' => 0,
            'status' => 'baru'
        ]);

        $transaksi->save();
        // DB::commit();

        return redirect('/transaksi-detail/' . $transaksi->id);

    // } catch(\Exception $exp) {
        
        // DB::rollBack(); 
        // return back()->with('error', 'Transaksi gagal');

    // }


    }

    public function update($id)
    {

        $old_status = Transaksi::where('id', $id)->value('status');

        if($old_status == 'baru') $new_status = 'proses';
        elseif($old_status == 'proses') $new_status = 'selesai';
        elseif($old_status == 'selesai') $new_status = 'diambil';
        else $new_status = $old_status;
        
        Transaksi::where('id', $id)->update([
            'status' => $new_status
        ]);

        return redirect('/transaksi')->with('success', 'Status berhasil diubah');

    }

    public function history()
    {
        $history = Transaksi::where('status', 'diambil')->get();
        return view('transaksi.history', compact('history'));
    }
}
