<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();

        return view('admin.pages.kontak.index', [
            'title' => 'Kelola Kontak',
            'item' => $kontak
        ]);
    }

    public function update()
    {
        $data = request()->validate([
            'no_telepon' => ['required', 'numeric', 'digits_between:10,15'], 
            'email' => ['required', 'regex:/^[a-zA-Z0-9._@]+$/'],
            'instagram' => ['required', 'regex:/^[a-zA-Z0-9._]+$/'],
            'whatsapp' => ['required', 'numeric', 'digits_between:10,15'],
        ],[
            'no_telepon.required' => 'Nomor telepon harus diisi.',
            'no_telepon.numeric' => 'Nomor telepon hanya boleh berisi angka.',
            'no_telepon.digits_between' => 'Nomor telepon maksimal 15 digit.',
            'email.required' => 'Email harus diisi.',
            'email.regex' => 'Email hanya boleh berisi huruf, angka, titik, underscore, dan simbol @.',
            'instagram.required' => 'Instagram harus diisi.',
            'instagram.regex' => 'Instagram hanya boleh berisi huruf, angka, titik, dan underscore.',
            'whatsapp.required' => 'Nomor WhatsApp harus diisi.',
            'whatsapp.numeric' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'whatsapp.digits_between' => 'Nomor WhatsApp maksimal 15 digit.',
    ]);
        $kontak = Kontak::first();
        if ($kontak)
            $kontak->update($data);
        else
            Kontak::create($data);
        return redirect()->back()->with('success', 'Kontak berhasil disimpan.');
    }
}
