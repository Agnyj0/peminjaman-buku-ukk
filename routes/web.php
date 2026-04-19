<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // LIST BUKU
    Route::get('/buku-user', function () {

        $buku = Buku::when(request('search'), function ($q) {
            $q->where('judul', 'like', '%'.request('search').'%')
              ->orWhere('penulis', 'like', '%'.request('search').'%');
        })->get();

        return view('user.buku', compact('buku'));

    })->name('buku.user');

    // DETAIL BUKU
    Route::get('/detail-buku/{id}', [BukuController::class, 'showUser'])
        ->name('buku.show.user');

    // PINJAM BUKU
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

    // RIWAYAT
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])
        ->name('riwayat');

    // KEMBALIKAN (FIXED - MODEL BINDING)
    Route::put('/peminjaman/kembalikan/{peminjaman}', [PeminjamanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');

    // NOTIFIKASI
    Route::get('/notifikasi', function () {

        $notif = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<=', now()->addDays(2))
            ->get();

        return view('user.notif', compact('notif'));

    })->name('notifikasi');

});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {

        $search = request('search');

        $peminjaman = Peminjaman::with(['user','buku'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%$search%");
                })
                ->orWhereHas('buku', function ($b) use ($search) {
                    $b->where('judul', 'like', "%$search%");
                });
            })
            ->get();

        $totalDenda = 0;
        $totalBelumBayar = 0;
        $totalLunas = 0;

        foreach ($peminjaman as $p) {
            $denda = $p->denda_realtime ?? 0;

            $totalDenda += $denda;

            if (($p->status_bayar_fix ?? null) == 'lunas') {
                $totalLunas += $denda;
            } else {
                $totalBelumBayar += $denda;
            }
        }

        $listTerlambat = Peminjaman::with(['user','buku'])
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', now())
            ->get();

        return view('admin.dashboard', [
            'admin' => Auth::user(),
            'search' => $search,

            'totalBuku' => Buku::count(),
            'totalUser' => User::count(),
            'totalPeminjaman' => Peminjaman::count(),
            'peminjamanAktif' => Peminjaman::where('status', 'dipinjam')->count(),

            'totalDenda' => $totalDenda,
            'totalBelumBayar' => $totalBelumBayar,
            'totalLunas' => $totalLunas,

            'listTerlambat' => $listTerlambat,
            'terlambat' => $listTerlambat->count(),
            'jatuhTempo' => Peminjaman::whereDate('tanggal_kembali', now()->addDay())->get(),

            'peminjaman' => $peminjaman,
        ]);

    })->name('dashboard');

    // USERS
    Route::get('/users', function () {

        $users = User::latest()
            ->when(request('search'), function ($q) {
                $q->where('name', 'like', '%'.request('search').'%')
                  ->orWhere('email', 'like', '%'.request('search').'%');
            })
            ->get();

        return view('admin.users', compact('users'));

    })->name('users');

    // BUKU CRUD
    Route::resource('buku', BukuController::class);

    // PEMINJAMAN ADMIN
    Route::get('/peminjaman', [PeminjamanController::class, 'indexAdmin'])
        ->name('peminjaman');

    Route::put('/peminjaman/{peminjaman}', [PeminjamanController::class, 'update'])
        ->name('peminjaman.update');

    // LAPORAN
    Route::get('/laporan', function () {

        $query = Peminjaman::with(['user','buku']);

        if (request('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', request('dari'));
        }

        if (request('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', request('sampai'));
        }

        $data = $query->get();

        return view('admin.laporan.index', compact('data'));

    })->name('laporan');

    // PDF
    Route::get('/laporan/pdf', function () {

        $data = Peminjaman::with(['user','buku'])->get();
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('data'));

        return $pdf->download('laporan-peminjaman.pdf');

    })->name('laporan.pdf');

    // EXCEL
    Route::get('/laporan/excel', function () {

        return Excel::download(
            new PeminjamanExport(request('dari'), request('sampai')),
            'laporan-peminjaman.xlsx'
        );

    })->name('laporan.excel');

});

require __DIR__.'/auth.php';