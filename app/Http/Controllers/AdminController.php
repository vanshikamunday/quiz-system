<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find admin by name & password (plain text)
        $admin = Admin::where('name', $request->name)
            ->where('password', $request->password)
            ->first();

        // Check admin
        if (!$admin) {
            return back()->withErrors([
                'user' => 'Invalid admin name or password!'
            ])->withInput();
        }
        // Store admin session
        // session(['admin_id' => $admin->id]);
        Session::put('admin',$admin);
        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
       $admin =  Session::get(('admin'));
        if($admin){
            return view('admin',["name"=>$admin->name]);
        }
        else{
            return redirect()->route('dashboard');
        }
    }

    public function categories(){
        $admin = Session::get('admin');
        if($admin){
            return view ('categories',["name"=>$admin->name]);
        }else{
            return redirect('admin-login');
        }
    }

    public function logout(){
        Session::forget('admin');
        return redirect()->route('admin.login');
    }

    public function addCategory(Request $request){
        $admin = Session::get('admin');
        $category = new Category();
        $category->name = $request->category;
        $category->creator = $admin->name;
        if($category->save()){
            return $request;

        }
    }
}
