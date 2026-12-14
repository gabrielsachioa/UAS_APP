<?php

namespace App\Http\Controllers;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $data = Peralatan::all();
        return view('peralatan.index', compact('data'));
    }
}
