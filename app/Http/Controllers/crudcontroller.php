<?php

namespace App\Http\Controllers;

use App\Models\sunanda;
use App\Models\aditya;
use App\Models\contech;
use App\Models\maxsell;
use App\Models\ntech;
use App\Models\wonder;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class crudcontroller extends Controller
{
    //
    public function showsunanda()
    {
        $data = sunanda::get();
        return view('waterproofing', compact('data'));
    }

    public function showaditya()
    {
        $data = aditya::get();
        return view('cement', compact('data'));
    }

    public function showcontech()
    {
        $data = contech::get();
        return view('electronicscale', compact('data'));
    }

    public function showntech()
    {
        $data = ntech::get();
        return view('cctv', compact('data'));
    }

    public function showmaxsell()
    {
        $data = maxsell::get();
        return view('countingmachine', compact('data'));
    }

    public function showwonder()
    {
        $data = wonder::get();
        return view('accblock', compact('data'));
    }

    public function storesunanda(Request $request)
    {

        $product = new sunanda();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/sunanda'), $filename);
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('adminsunanda');
        }
    }

    public function storewonder(Request $request)
    {

        $product = new wonder();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/wonder'), $filename);
            // Rest of your code to save the data
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('adminwonder');
        }
    }

    public function storentech(Request $request)
    {

        $product = new ntech();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/ntech'), $filename);
            // Rest of your code to save the data
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('adminntech');
        }
    }

    public function storemaxsell(Request $request)
    {

        $product = new maxsell();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/maxsell'), $filename);
            // Rest of your code to save the data
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('adminmaxsell');
        }
    }

    public function storecontech(Request $request)
    {

        $product = new contech();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/contech'), $filename);
            // Rest of your code to save the data
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('admincontech');
        }
    }

    public function storeaditya(Request $request)
    {

        $product = new aditya();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/aditya'), $filename);
            // Rest of your code to save the data
            $product->image = $filename;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->save();
            return view('adminaditya');
        }
    }

    public function adminshowsunanda(Request $request)
    {
        if ($request->ajax()) {
            $data = sunanda::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/sunanda/' . $data->image . '" alt="sunanda-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('sunandadelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm" align=center>Delete</a>&nbsp;';
                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (sunanda $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('sunandadata');
    }

    public function adminshowntech(Request $request)
    {

        if ($request->ajax()) {
            $data = ntech::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/ntech/' . $data->image . '" alt="ntech-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('ntechdelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm">Delete</a>&nbsp;';

                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (ntech $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('ntechdata');
    }

    public function adminshowcontech(Request $request)
    {

        if ($request->ajax()) {
            $data = contech::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/contech/' . $data->image . '" alt="contech-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('contechdelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm">Delete</a>&nbsp;';

                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (contech $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('contechdata');
    }

    public function adminshowmaxsell(Request $request)
    {

        if ($request->ajax()) {
            $data = maxsell::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/maxsell/' . $data->image . '" alt="maxsell-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('maxselldelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm">Delete</a>&nbsp;';

                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (maxsell $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('maxselldata');
    }

    public function adminshowwonder(Request $request)
    {

        if ($request->ajax()) {
            $data = wonder::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/wonder/' . $data->image . '" alt="wonder-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('wonderdelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm">Delete</a>&nbsp;';

                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (wonder $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('wonderdata');
    }

    public function adminshowaditya(Request $request)
    {

        if ($request->ajax()) {
            $data = aditya::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {

                    $img = '<img src="images/aditya/' . $data->image . '" alt="aditya-product" width="100px" height="100px">';
                    return $img;

                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="' . route('adityadelete', $row->id) . '" onclick="return confirm(`Are You Sure?you want to delete?`)" class="del btn btn-danger btn-sm">Delete</a>&nbsp;';

                    return $btn;

                })
                ->rawColumns(['action','image'])
                ->setRowClass(function ($user) {
                    return $user->id % 2 == 0 ? 'alert-danger' : 'alert-primary';
                })
                ->editColumn('created_at', function (aditya $user) {
                    return $user->created_at->diffForHumans();
                })
                ->make(true);
        }
        return view('adityadata');

    }

    public function sunandadelete($id)
    {
        $data = sunanda::where('id', $id)->delete();
        return view('sunandadata');
    }

    public function contechdelete($id)
    {
        $data = contech::where('id', $id)->delete();
        return view('contechdata');
    }

    public function ntechdelete($id)
    {
        $data = ntech::where('id', $id)->delete();
        return view('ntechdata');
    }

    public function wonderdelete($id)
    {
        $data = wonder::where('id', $id)->delete();
        return view('wonderdata');
    }

    public function maxselldelete($id)
    {
        $data = maxsell::where('id', $id)->delete();
        return view('maxselldata');
    }

    public function adityadelete($id)
    {
        $data = aditya::where('id', $id)->delete();
        return view('adityadata');
    }

}
