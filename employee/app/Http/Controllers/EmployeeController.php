<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function create(){
        return view('create'); 
    }
    public function store(Request $request){
        $imageName=time().".".$request->img->extension();
        $request->img->move(public_path('images'),$imageName);
        // dd($req);
        Employee::create([
            'name'=>$request->name,
            'age'=>$request->age,
            'tel'=>$request->tel,
            'img'=>$imageName,
        ]);
        //return "Data Stored Successfully";
        return redirect('/show');
    }
    public function show(){
        $data = Employee::all();
        return view('show',compact('data'));
    }
    public function edit($id)
    {
        $data = Employee::find($id);
        return view('edit',compact('data'));
    }
    public function update(Request $request,$id)
    {
        $data = Employee::find($id);

        $data->name = $request->name;
        $data->age = $request->age;
        $data->tel = $request->tel;
        $data->img = $request->img;
        
        $data->save();
        return redirect(('/show'));
    }
    // public function delete($id){
    //     $data=Employee::find($id);
    //     $data->delete();
    //     return redirect('/show');
    // }
    public function delete($id){
         $data=Employee::find($id);
         unlink(public_path('images/'.$data->img));
         $data->delete();
         return redirect('/show');
     }



}
