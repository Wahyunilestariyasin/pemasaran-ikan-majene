<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Concerns\MengambilKatalog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    use MengambilKatalog;

    /** Katalog untuk pembeli yang sudah login: ada form pesan langsung pada setiap kartu ikan. */
    public function index(Request $request)
    {
        return view('roles.pembeli.katalog', $this->dataKatalog($request));
    }
}
