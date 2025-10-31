<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\PesananItem;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanans = Pesanan::with(['menu', 'pelanggan', 'user', 'items.menu'])->get();
        return view('pesanans.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        $pelanggans = Pelanggan::all();
        return view('pesanans.create', compact('menus', 'pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idpelanggan' => 'required|exists:pelanggans,idpelanggan',
            'items' => 'required|array|min:1',
            'items.*.idmenu' => 'required|exists:menus,idmenu',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $pesanan = new Pesanan();
        $pesanan->idpelanggan = $request->idpelanggan;
        $pesanan->iduser = auth()->id();
        // Set legacy fields to first item to satisfy non-null columns
        $firstItem = $request->items[0];
        $pesanan->idmenu = $firstItem['idmenu'];
        $pesanan->jumlah = $firstItem['jumlah'];
        $pesanan->save();

        foreach ($request->items as $row) {
            $menu = Menu::findOrFail($row['idmenu']);
            PesananItem::create([
                'idpesanan' => $pesanan->idpesanan,
                'idmenu' => $menu->idmenu,
                'jumlah' => (int)$row['jumlah'],
                'harga' => (int)$menu->harga,
            ]);
        }

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['menu', 'pelanggan', 'user', 'items.menu']);
        return view('pesanans.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pesanan $pesanan)
    {
        $menus = Menu::all();
        $pelanggans = Pelanggan::all();
        $pesanan->load('items');
        return view('pesanans.edit', compact('pesanan', 'menus', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'idpelanggan' => 'required|exists:pelanggans,idpelanggan',
            'items' => 'required|array|min:1',
            'items.*.idmenu' => 'required|exists:menus,idmenu',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $firstItem = $request->items[0];
        $pesanan->update([
            'idpelanggan' => $request->idpelanggan,
            'iduser' => auth()->id(),
            'idmenu' => $firstItem['idmenu'],
            'jumlah' => $firstItem['jumlah'],
        ]);

        // reset and recreate items for simplicity
        $pesanan->items()->delete();
        foreach ($request->items as $row) {
            $menu = Menu::findOrFail($row['idmenu']);
            PesananItem::create([
                'idpesanan' => $pesanan->idpesanan,
                'idmenu' => $menu->idmenu,
                'jumlah' => (int)$row['jumlah'],
                'harga' => (int)$menu->harga,
            ]);
        }

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}