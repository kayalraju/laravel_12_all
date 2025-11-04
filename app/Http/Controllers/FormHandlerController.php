<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Rules\CustomRule;

class FormHandlerController extends Controller
{
    public function handleForm()
    {
        return view('form');
    }

    public function submitForm(Request $request)
    {
        dd($request->all());  
    }

    //form validation 

    public function formhanlde()
    {
        return view('formvalidation');
    }
    
    public function formsubmit(Request $request){

        //default validation and custom validation
       $validateData=$request->validate([
           'name'=>'required|min:3',
           'email'=>'required|email',
           'phone'=>'required|numeric|min:10',
           'city'=>'required|min:3',
           'skill'=>'required',
           'gender'=>'required',
           'state'=>'required',
           'age'=>'required|numeric'
       ],[
           'name.required'=>'Name filed is required',
           'name.min'=>'Name must be at least 3 characters',
           'email.required'=>'Email is required',
           'phone.required'=>'Phone is required',
           'city.required'=>'City is required',
           'skill.required'=>'Skill is required',
           'gender.required'=>'Gender is required',
           'state.required'=>'State is required',
           'age.required'=>'Age is required'
       ]);
        dd($request->all());
       return redirect()->route('home')->with('success','Form submitted successfully');
        
    }



    //form validation rules

    public function formvalidationrule()
    {
        return view('formvalidationRoule');
    }
    
    public function formsubmitrule(Request $request){

       $request->validate([
            'name' => ['required', 'min:3', new CustomRule],
            'email' => ['required', new CustomRule], // Custom email validation
            'phone' => 'required|numeric|min:10',
            'city' => ['required', 'min:3', new CustomRule], // Custom uppercase validation
        ]);
        dd($request->all());
        return redirect()->route('home')->with('success','Form submitted successfully');    

    }
  
    //url generate 
    public function createUrlgenerate()
        {
            return view('generateUrl');
        }
   
}
