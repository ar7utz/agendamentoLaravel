<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class agendamentoController extends Controller
{
    public function index()
    {
        return view('agendamento');
    }
}
