<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas_dbkucing; 

class PenggunaController extends Controller
{
    public function index()
    {
        $data = Tugas_dbkucing::all();
        return view('tugas_dbkucing', compact('data'));
    }
}
