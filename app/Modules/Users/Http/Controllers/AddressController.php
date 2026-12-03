<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
        {
            $addresses = $request->user()->addresses()->latest('id')->get();

            return view('users::addresses.index', compact('addresses'));
        }
    
}