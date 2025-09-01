<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        // Here User is Model class

        $users = User::simplepaginate(3);
        return view('welcome',compact('users'));

        // $users = User::get();
        // return view('welcome',compact('users'));


        // whereIn

        // $users = User::whereIn('city',['karachi','lahore'])
        // ->get();
        // return view('welcome',compact('users'));

        // .12 "<>" not operator 

        // $users = User::where('age','<>',21)
        // ->get();
        // return view('welcome',compact('users'));

        // or

        // $users = User::whereNot('age',21)
        // ->get();
        // return view('welcome',compact('users'));

        //  11. first()

        // $users = User::where('city','karachi')
        // ->first();
        // return $users;

        // .10 ddRawSql

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->select('name','email')->ddRawSql();
        // return $users;

        // .9 dd()

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->select('name','email')->dd();
        // return $users;

        // .8 toRawSql()

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->select('name','email')->toRawSql();
        // return $users;

        //  .7 toSql()

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->select('name','email')->toSql();
        // return $users;

        //  .6

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->select('name','email')->get();
        // return view('welcome',compact('users'));

        // or

        // $users = User::whereCity('karachi')
        // ->get();
        // return view('welcome',compact('users'));

        // or

        // $users = User::where('city','karachi')
        // ->orWhere('age','>',22)->get();
        // return view('welcome',compact('users'));

        // .5

        // $users = User::where([
        //     ['city','karachi'],
        //     ['age','>','21']
        //     ])->get();
        // return view('welcome',compact('users'));

        // or

        // $users = User::where('city','karachi')
        // ->where('age','>','21')->get();
        // return view('welcome',compact('users'));


        // .4

        // $users = User::min('age');
        // return $users;

        // .3

        // $users = User::count();
        // return $users;

        // .2

        // As find() method gives data in an array forn not in json form so we can not return it into view file

        // $users = User::find([2,4],['name','email']);

        // or

        // $users = User::find(2,['name','email']);

        // or

        // $users = User::find(2);
        // return $users;

        // .1

        // $users = User::all();

        // return view('welcome',compact('users'));

        // return view('welcome', ['data' => $users]);

        // return $users;

        // foreach ($users as $user) {
        //     echo $user->name. "<br>";
        // }

        

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('addUser');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {     
        $request->validate([
            'username' =>'required|string',
            'useremail' => 'required|email',
            'usercity' => 'required|alpha',
            'userage' => 'required|numeric'
        ]);

        // Second Method
        
        User::create([
            'name' => $request->username,
            'email' => $request->useremail,
            'city' => $request->usercity,
            'age' => $request->userage
        ]);
        return redirect()->route('user.index')
        ->with('status', 'New User Added Successfully.');
        
        
        // First Method (By making Model's class object and from that object insert data in columns)

        // $user = new User;
        // // name = column-name,  username = form's field name
        // $user->name = $request->username; 
        // $user->email = $request->useremail;
        // $user->city = $request->usercity;
        // $user->age = $request->userage;

        // $user->save();

        // return redirect()->route('user.index')
        // ->with('status', 'New User Added Successfully.');





    //    User::create([

    //    ])
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $users = User::find($id);
        return view('viewUser',compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // id = primary-key column-name,  User = model's class name
    public function edit(string $id)
    {
        $users = User::find($id);
        return view('updateUser', compact('users'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation

        $request->validate([
            'username' =>'required|string',
            'useremail' => 'required|email',
            'usercity' => 'required|alpha',
            'userage' => 'required|numeric'
        ]);

        // Second Method = mass method

        $user = User::where('id',$id)->update([
            'name' => $request->username,
            'email' => $request->useremail,
            'city' => $request->usercity,
            'age'  => $request->userage
        ]);
        return redirect()->route('user.index')->with('status', 'User Data Updated Successfully');

        // First method = Class's Object method
        // $user = User::find($id);

        // $user->name = $request->username;
        // $user->email = $request->useremail;
        // $user->city = $request->usercity;
        // $user->age = $request->userage;

        // $user->save();

        // return redirect()->route('user.index')->with('status', 'User Data Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // second method
       
    //    User::destroy($id);
    //     return redirect()->route('user.index')->with('status', 'User Data Deleted Successfully');

        // first method

        $user = User::find($id);
        $user->delete();
        return redirect()->route('user.index')->with('status', 'User Data Deleted Successfully');
    }
}
