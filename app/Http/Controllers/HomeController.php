<?php

namespace App\Http\Controllers;
use App\Models\courses;

use App\Models\Home;
use Illuminate\Http\Request;
use Hash;
use Auth;
class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

       $courses=courses::all();
        return view('Home',compact('courses'));
    }
    //FORM DISPLAY FUNCTION FOR SUBJECT
    public function index2()
    {
        return view('course');
    }

    public function login_show()
    {
        return view('login');
    }
    public function web_show()
    {
        return view('web');
    }
    

    public function login(Request $request)
    {
     $name = $request->name;
    $password = $request->password;

    if(Auth::attempt(['Name' => $name, 'Password' => $password])) {
    $user = Auth::user();
         if($user->Subject_Id==3){
         return redirect()->route('login_show'); 
         }
         else if($user->Subject_Id==2){
         return redirect()->route('web_show'); 
         }
         else if($user->Subject_Id==1){
         return redirect()->route('web_show'); 
         }
         else if($user->Subject_Id==4){
         return redirect()->route('web_show'); 
         }
         else if($user->Subject_Id==8){
         return redirect()->route('web_show'); 
         }
         else{
            return redirect()->back();
         }
        }
    else{
            return redirect()->route('display_home');
            
        }

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $variable = new Home();
        $variable->Name = $request->name;
        $variable->Password =Hash::make($request->password);
        $variable->Subject_Id = $request->Subject;
        $variable->save();
        return redirect()->back();
    }
    //STORE FUNCTION FOR COURSE
    public function store2(Request $request)
    {
        $variable = new courses();
        $variable->Course_Name = $request->course_name;
        $variable->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Home $home)
    {
    
        $show=Home::all();
        return view('display',compact('show'));
    }


// DISPPLAY DATA OF SUBJECT 
    public function show2(Home $home)
    {
        $show=courses::all();
        return view('course_display',compact('show'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $edit = Home::find($request->id);
        // return view('update', compact('edit'));
        if($edit){
            return view('update', compact('edit'));
        }
        else{
            return redirect()->route('display_data');
        }
    }
    //COURSE EDIT
    public function edit2(Request $request)
    {
        $edit = courses::find($request->id);
        // return view('update', compact('edit'));
        if($edit){
            return view('course_update', compact('edit'));
        }
        else{
            return redirect()->route('display_courses');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $variable=Home::find($request->id);
        $variable->Name = $request->name;
        $variable->password = $request->password;
        $variable->update();
        // return view('display');
        return redirect()->route('display_data');
    }
    //COURSE UPDATE
    public function update2(Request $request)
    {
        $variable=courses::find($request->id);
        $variable->Course_Name = $request->course_name;
        $variable->update();
        // return view('display');
        return redirect()->route('display_courses');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        if($id){
            Home::destroy($id);
            return redirect()->route('display_data');
        }
        return redirect()->route('display_data');
    }
    //COURSE DELETE
    public function destroy2(Request $request)
    {
        $id = $request->id;
        if($id){
            courses::destroy($id);
            return redirect()->route('display_courses');
        }
        return redirect()->route('display_courses');
    }
}
