<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Alat;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

        
            'totalBarangDipinjam' => Peminjaman::sum('jumlah'),
            'peminjamanAktif' => Peminjaman::whereIn('status', ['menunggu', 'dipinjam'])->count(),
            'peminjamanSelesai' => Peminjaman::where('status', 'dikembalikan')->count(),
            'peminjamanTerbaru' => Peminjaman::with(['user', 'alat'])
                                    ->latest()
                                    ->take(5)
                                    ->get(),
        ]);
    }

    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $req)
    {
        Kategori::create($req->all());
        return back()->with('success', 'Kategori Ditambah');
    }

    public function destroyKategori($id)
    {
        Kategori::destroy($id);
        return back()->with('success', 'Kategori Dihapus');
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $req, $id)
    {
        $k = Kategori::findOrFail($id);
        $k->update($req->all());
        return redirect()->route('admin.kategori')->with('success', 'Kategori Diupdate');
    }

    public function alat()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();
        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function storeAlat(Request $req)
    {
            $path = null; 

    if ($req->hasFile('foto')) {
        $path = $req->file('foto')->store('alat', 'public');
    }
        Alat::create([
            'nama_alat'   => $req->nama_alat,
            'stok'        => $req->stok,
            'kategori_id' => $req->kategori_id,
            'foto'        => $path,
        ]);
        return back()->with('success', 'Alat Ditambah');
    }

    public function destroyAlat($id)
    {
        Alat::destroy($id);
        return back()->with('success', 'Alat Dihapus');
    }

    public function editAlat($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.edit_alat', compact('alat', 'kategoris'));
    }

    public function updateAlat(Request $req, $id)
    {
        $a = Alat::findOrFail($id);
        $a->update($req->all());
        return redirect()->route('admin.alat')->with('success', 'Alat Diupdate');
    }

    public function User()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    public function storeUser(Request $req)
    {
        User::create([
            'name'     => $req->name,
            'email'    => $req->email,
            'password' => bcrypt($req->password),
            'role'     => $req->role,
        ]);
        return back()->with('success', 'User Ditambah');
    }

    public function destroyUser($id)
    {
        User::destroy($id);
        return back()->with('success', 'User Dihapus');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $req, $id)
    {
        $u = User::findOrFail($id);
        $data = [
            'name'  => $req->name,
            'email' => $req->email,
            'role'  => $req->role,
        ];
        if ($req->password) {
            $data['password'] = bcrypt($req->password);
        }
        $u->update($data);
        return redirect()->route('admin.user')->with('success', 'User Diupdate');
    }

    public function Peminjaman()
    {
        $peminjamans = Peminjaman::with(['alat', 'user'])->latest()->get();
        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function destroyPeminjaman($id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->alat->increment('stok');
        $p->delete();
        return back()->with('success', 'Peminjaman Dihapus');
    }

    public function storePeminjaman($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->stok <= 0) {
            return back()->with('error', 'Stok habis!');
        }

        Peminjaman::create([
            'alat_id'         => $alat->id,
            'user_id'         => auth()->id(),
            'jumlah'          => 1,
            'tanggal_pinjam'  => now(),
            'tanggal_kembali' => now()->addDays(3),
            'status'          => 'dipinjam',
        ]);

        $alat->decrement('stok');
        return back()->with('success', 'Alat Berhasil Dipinjam');
    }

    public function kembalikanPeminjaman($id)
    {
        $peminjamans = Peminjaman::findOrFail($id);
        $peminjamans->update([
            'tanggal_dikembalikan' => now(),
            'status'               => 'dikembalikan',
        ]);
        $peminjamans->alat->increment('stok');
        return back()->with('success', 'Alat Berhasil Dikembalikan');
    }
}