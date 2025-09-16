<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::latest()->paginate(10);
        return view('form.index', compact('forms'));
    }


    public function create()
    {
        return view('form.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam'   => 'required',
            'nama_barang'     => 'required',
            'jumlah_barang'   => 'required|integer',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        Form::create([
            'nama_peminjam'   => $request->nama_peminjam,
            'nama_barang'     => $request->nama_barang,
            'jumlah_barang'   => $request->jumlah_barang,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'pending',
        ]);

        return redirect('/');
    }

    public function approve($id)
    {
        $form = Form::findOrFail($id);
        $form->status = 'approved';
        $form->save();

        return redirect()->back()->with('success', 'Form berhasil di-approve');
    }

    public function decline($id)
    {
        $form = Form::findOrFail($id);
        $form->delete();
        

        return redirect()->back()->with('success', 'Form berhasil di-decline');
    }
}
