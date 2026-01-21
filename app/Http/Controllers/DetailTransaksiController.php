<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Jenis;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    public function index($id)
    {

        $jenis = Jenis::all();
        $transaksi = Transaksi::find($id);
        $detail = DetailTransaksi::where('id_transaksi', $id)->get();
        $pelanggan = Pelanggan::where('id', $transaksi->id_pelanggan)->first();
        $total = DetailTransaksi::where('id_transaksi', $id)->sum('subtotal');

        return view('transaksi.detail', compact('jenis', 'transaksi', 'detail', 'total', 'pelanggan'));
    }

    public function create(Request $request)
    {
        $subtotal = Jenis::where('id', $request->id_jenis)->value('harga') * $request->jumlah;
        $detail = DetailTransaksi::create([
            'id_transaksi' => $request->id_transaksi,
            'id_jenis' => $request->id_jenis,
            'jumlah' => $request->jumlah,
            'subtotal' => $subtotal
        ]);

        $detail->save();

        return redirect('/transaksi-detail/' . $request->id_transaksi);
    }
    
    public function destroy($id_transaksi, $id)
    {
        DetailTransaksi::destroy($id);
        return redirect('/transaksi-detail/' . $id_transaksi);
        
    }

    public function store(Request $request)
    {
        Transaksi::where('id', $request->id_transaksi)->update([
            'total' => $request->total
        ]);
        
        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan');
    }
}
