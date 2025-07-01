<?php

namespace App\Http\Controllers;

class SchoolListController extends Controller
{
    public function rizwoods()
    {
        // Return the rizwoods view inside the schoolList folder
        return view('schoolList.rizwoods');
    }

    public function cts()
    {
        // Return the rizwoods view inside the schoolList folder
        return view('schoolList.cts');
    }

    public function cec()
    {
        // Return the rizwoods view inside the schoolList folder
        return view('schoolList.cec');
    }
}
