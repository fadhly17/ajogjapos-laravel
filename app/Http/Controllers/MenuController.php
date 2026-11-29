<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Menu;

class MenuController extends Controller
{
    public function indexKategori()
    {
        $kategoriList = Kategori::withCount('menu')->orderBy('nama_kategori')->get();
        return view('kategori.index', compact('kategoriList'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|unique:kategori,nama_kategori']);
        Kategori::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyKategori($id)
    {
        $kategori = Kategori::withCount('menu')->findOrFail($id);
        if ($kategori->menu_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh menu.');
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function indexMenu(Request $request)
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $query = Menu::with('kategori');

        if ($request->has('kat') && $request->kat != 0) {
            $query->where('id_kategori', $request->kat);
        }

        $menuList = $query->orderBy('nama_menu')->get();
        $editMenu = null;

        if ($request->has('edit')) {
            $editMenu = Menu::find($request->edit);
        }

        return view('menu.index', compact('menuList', 'kategoriList', 'editMenu'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'nama_menu'   => 'required',
            'harga'       => 'required|numeric|min:0',
            'id_kategori' => 'required',
            'status'      => 'required|in:Tersedia,Nonaktif',
            'foto'        => 'nullable|image|max:5120',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu'), $filename);
            $data['gambar'] = $filename;
        }

        Menu::create($data);
        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'nama_menu'   => 'required',
            'harga'       => 'required|numeric|min:0',
            'id_kategori' => 'required',
            'status'      => 'required|in:Tersedia,Nonaktif',
            'foto'        => 'nullable|image|max:5120',
        ]);

        $menu = Menu::findOrFail($id);
        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu'), $filename);
            $data['gambar'] = $filename;
        }

        $menu->update($data);
        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function toggleMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->status = $menu->status === 'Tersedia' ? 'Nonaktif' : 'Tersedia';
        $menu->save();
        return back()->with('success', 'Status menu berhasil diubah.');
    }

    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
