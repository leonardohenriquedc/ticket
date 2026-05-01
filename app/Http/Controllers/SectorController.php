<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index(Request $request){
        $sectors = Sector::all();
        return view('view-sectors', compact('sectors'));
    }

    public function newSector(){
        return view('create-sector');
    }

    public function viewSector($id){
        $sector = Sector::findOrFail($id);

        return view('view-sector', compact('sector'));
    }

    public function create(Request $request){
        
        $name = $request->input('name');

        $sector = Sector::create(['name' => $name]);

        $sector->save();

        return redirect()->route('view-sectors');
    }

    public function update($id, Request $request) {
        $name = $request->input('name');

        $sector = Sector::findOrFail($id);

        $sector->update(['name' => $name]);

        return redirect()->route('view-sectors');
    }
}
