<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jenis = Jenis::all();
        return view('jenis.index', compact('jenis'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'jenis' => 'required',
            'harga' => 'required|numeric',
        ], [
            'jenis.required' => 'Nama Jenis wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.numeric' => 'Harus berupa angka',
        ]);

        $jenis = Jenis::create($validatedData);

        $jenis->save();

        return redirect('/jenis')->with('success', 'Jenis berhasil ditambahkan');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jenis  $jenis
     * @return \Illuminate\Http\Response
     */
    public function show(Jenis $jenis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jenis  $jenis
     * @return \Illuminate\Http\Response
     */
    public function edit(Jenis $jeni)
    {
        // $jenis = DB::select(
        //     'CALL select_data('.$jeni->id.')'
        //  );
        $jenis = Jenis::where('id', $jeni->id)->get();

         return view('jenis.edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Jenis  $jenis
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Jenis $jeni)
    {

        $rules = [
            'harga' => 'required|numeric',
        ];

        $validator = [
            'harga.required' => 'Tarif wajib diisi',
            'harga.numeric' => 'Harus berupa angka',
        ];

        if($jeni->jenis != $request->jenis)
        {
            $rules['jenis'] = 'unique:jenis';
            $validator['jenis.unique'] = 'Jenis sudah ada';
        } 
        
        $validatedData = $request->validate($rules, $validator);        
        Jenis::where('id', $jeni->id)->update($validatedData);

        return redirect('/jenis')->with('success', 'Jenis berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jenis  $jenis
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Jenis::destroy($id);
        return redirect('/jenis')->with('success', 'Jenis telah dihapus'); 
    }
}
