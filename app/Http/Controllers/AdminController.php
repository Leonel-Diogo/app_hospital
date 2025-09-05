<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class AdminController extends Controller
{
    public function create()
    {
        return view('admin.add_doctors');
    }
    public function storeDoctors(Request $request)
    {
        $doctor = new Doctor();
    }
    #

}
