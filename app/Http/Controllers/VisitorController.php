<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Visitor; // Add this import
use DataTables;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Get today's visitors count
        $todayVisitors = Visitor::whereDate('created_at', today())->count();
        
        return view('visitor', compact('todayVisitors'));
    }

    public function create()
{
    $departments = Department::all();
    return view('add_visitor', compact('departments'));
}

    // Add this new method:
    public function store(Request $request)
    {
        $data = $request->validate([
            'visitor_name' => 'required',
            'meet_person_name' => 'required|array',
            'department' => 'required',
            'in_time' => 'required',
            'status' => 'required'
        ]);
    
        // Convert array to string
        $data['meet_person_name'] = implode(', ', $data['meet_person_name']);
    
        Visitor::create($data);
    
        return redirect()->route('visitor')->with('success', 'Visitor added!');
    }

    function fetch_all(Request $request)
    {
        if($request->ajax())
        {
            $data = Visitor::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    return '<a href="/visitor/edit/'.$row->id.'" class="btn btn-primary btn-sm">Edit</a>&nbsp;<button type="button" class="btn btn-danger btn-sm delete" data-id="'.$row->id.'">Delete</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    function add()
    {
        return view('add_visitor');
    }


    function add_validation(Request $request)
    {
        $request->validate([
            'visitor_name' => 'required',
            'meet_person_name' => 'required',
            'department' => 'required',
            'in_time' => 'required',
            'status' => 'required'
        ]);
    
        $data = $request->all();

        Visitor::create([
            'visitor_name' => $request->visitor_name,
            'visitor_meet_person_name' => $request->meet_person_name,
            'visitor_department' => $request->department,
            'visitor_enter_time' => $request->in_time,
            'visitor_status' => $request->status,
            'visitor_enter_by' => Auth::id()
        ]);
    
        return redirect('visitor')->with('success', 'Visitor added successfully!');
    }
    public function edit($id)
    {
        $data = Visitor::findOrFail($id);
        return view('edit_visitor', compact('data'));
    }


    public function edit_validation(Request $request)
    {
        $request->validate([
            'visitor_name'             =>  'required',
            'visitor_meet_person_name' =>  'required',
            'visitor_department'       =>  'required',
            'visitor_enter_time'      =>  'required',
            'visitor_status'          =>  'required'
        ]);
    
        $data = $request->all();
    
        $form_data = [
            'visitor_name'             =>  $data['visitor_name'],
            'visitor_meet_person_name' =>  $data['visitor_meet_person_name'],
            'visitor_department'      =>  $data['visitor_department'],
            'visitor_enter_time'      =>  $data['visitor_enter_time'],
            'visitor_out_time'        =>  $data['visitor_out_time'],
            'visitor_status'          =>  $data['visitor_status']
        ];
    
        Visitor::whereId($data['hidden_id'])->update($form_data);
    
        return redirect('visitor')->with('success', 'Visitor Data Updated');
    }

    function delete($id)
    {
        $data = Visitor::findOrFail($id);
        $data->delete();
        return redirect('visitor')->with('success', 'visitor Data Removed');
    }
   
}