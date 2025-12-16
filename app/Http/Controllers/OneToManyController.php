<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deperment;
use App\Models\Employee;

class OneToManyController extends Controller
{
    public function createDeperment()
    {
        return view('onetomany.deparment');
    }

    public function storeDeperment(Request $request)
    {
        $deparment = new Deperment();
        $deparment->name = $request->name;
        $deparment->save();
        return redirect()->route('employee');
    }

    public function createEmployee()
    {
        $deparments = Deperment::all();
        return view('onetomany.employee', compact('deparments'));
    }

    public function storeEmployee(Request $request)
    {

        //dd($request->all());
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'deparments_id' => 'required'
        ]);
        if($request){
            $deparment = Deperment::find($request->deparments_id);
            $deparment->employees()->create($request->all());
        }

    
       

        return redirect()->route('employee.deperment.list')->with('success', 'Employee created');
    }







    public function employeedepermentList(){
        $employees = Employee::with('department')->get();
        
        return view('onetomany.index', compact('employees'));
    }

    //deperment wise employee list
    public function depermentEmployeeList($id){
        $employees = Employee::where('department_id', $id)->get();
        dd($employees);
        return view('onetomany.index', compact('employees'));
    }

   
}
