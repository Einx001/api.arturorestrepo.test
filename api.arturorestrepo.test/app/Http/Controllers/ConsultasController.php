<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Graduate;


class ConsultasController extends Controller
{
    public function index()
    {
        $graduates = Graduate::included()
            ->filter()
            ->getOrPaginate();

        //$graduates = Graduate::with(['academicTitles', 'companies'])->get();

        return response()->json($graduates);
    }
}
