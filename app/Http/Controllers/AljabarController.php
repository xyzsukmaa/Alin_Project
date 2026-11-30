<?php

namespace App\Http\Controllers;

use App\Services\LinearAlgebra;
use Illuminate\Http\Request;

class AljabarController extends Controller
{
    public function index()
    {
        return view('aljabar.index', ['hasil' => null, 'in' => []]);
    }

    public function hitung(Request $request)
    {
        $data = $request->validate([
            'operasi' => ['required', 'string'],
            'a' => ['required', 'string', 'max:2000'],
            'b' => ['nullable', 'string', 'max:2000'],
            'k' => ['nullable', 'string', 'max:20'],
            'indeks' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            $hasil = LinearAlgebra::jalankan(
                $data['operasi'],
                $data['a'],
                $data['b'] ?? null,
                $data['k'] ?? '1',
                (int) ($data['indeks'] ?? 1)
            );
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['galat' => $e->getMessage()]);
        }

        return view('aljabar.index', ['hasil' => $hasil, 'in' => $data]);
    }
}
