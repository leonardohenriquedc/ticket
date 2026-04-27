<?php

namespace App\Http\Controllers;

use App\Models\Calls;
use App\Models\Sector;
use App\Models\Status;
use DateTime;
use Illuminate\Http\Request;

class CallController extends Controller
{

    public function newCall(){

        $sectors = Sector::all();

        return view('open-call', compact('sectors'));
    }

    public function create(Request $request){
        $sector = $request->input('sector');
        $description = $request->input('description');

        $user = $request->user();

        $sector = Sector::where('name', $sector)->first();

        if(!$sector) {
            return redirect("/");
        }

        $call = Calls::create([
            'sector_id' => $sector->id,
            'user_id' => $user->id,
            'status' => Status::OPEN,
            'description' => 'Alguma descrição',
        ]);

        $call->save();

        return view('dashboard');
    }
}
