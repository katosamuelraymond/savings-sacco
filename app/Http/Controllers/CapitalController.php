<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('index');
    }
public function profile()
    {
        return view('profile');

    }
    public function login()
    {
        return view('login');
    }
    public function logout()
    {
        return view('logout');
    }
    public function members()
    {
        return view('members');
    }
    public function memberreg()
    {
        return view('memberreg');
    }
    public function report()
    {
        return view('report');
    }
    public function loan()
    {
        return view('loan');
    }
    public function contribution()
    {
        return view('contribution');
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $capital = new Capital();
        
        $capital->name = $request->input ('name');
        $capital->gendar = $request->input ('gendar');
        $capital->dob = $request->input ('dob');
        $capital->address = $request->input ('address');
        $capital->phone = $request->input ('phone');
        $capital->email = $request->input ('email');
        $capital->job_type = $request->input ('job_type');
        $capital->national_id = $request->input ('national_id');
        $capital->password = $request->input ('password');
        $capital->confirm_password = $request->input ('confirm_password ');
        $capital->save();

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Capital  $capital
     * @return \Illuminate\Http\Response
     */
    public function show(Capital $capital)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Capital  $capital
     * @return \Illuminate\Http\Response
     */
    public function edit(Capital $capital)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Capital  $capital
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Capital $capital)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Capital  $capital
     * @return \Illuminate\Http\Response
     */
    public function destroy(Capital $capital)
    {
        //
    }
}
