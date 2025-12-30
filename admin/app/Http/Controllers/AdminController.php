<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Carbon\Carbon;
class AdminController extends Controller
{
    //

    public function register(){
        return view('register');
    }

    public function dashboard(){

        $activeTimeWindow = Carbon::now()->subDays(30);
        $users = DB::table('users')
                ->join('sessions', 'users.id', '=', 'sessions.user_id')
                ->where('users.role', 'publisher')
                ->where('sessions.last_activity', '>=', $activeTimeWindow->timestamp)
                ->distinct('users.id')
                ->count('users.id');


        $activeTaskWindow = Carbon::now()->startOfMonth();
        $task_completed = DB::table('clicks')
                ->where('created_at', '>=', $activeTaskWindow)
                ->count();   


        $activeTaskLastWindow = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();
        $task_completed_lastmonth = DB::table('clicks')
                ->whereBetween('created_at', [$activeTaskLastWindow, $endOfLastMonth])
                ->count(); 

        $all_users = DB::table('users')
                ->where('users.role', 'publisher')
                ->count();                 

        $pending_payment = DB::table('payment_requests')
                ->where('status', 'pending')
                ->sum('amount');

        $liability = DB::table('clicks')
                ->sum('cost');

        $admin_balance = DB::table('admincredit')
                ->select('credit')
                ->where('id', 1) // Assuming there's only one record for admin credit
                ->value('credit');

        $userlist = DB::table('users')
                ->where('role', 'publisher')
                ->select('id', 'name', 'country', 'created_at','account_id')
                ->paginate(100);

        $payment_requests = DB::table('payment_requests')
                ->select('payment_requests.*', 'users.name','users.country')
                ->join('users', 'payment_requests.user_id', '=', 'users.id')
                ->where('payment_requests.status', 'pending')
                ->get();

            $usersByCountry = DB::table('users')
            ->select('country', DB::raw('count(*) as count'))
            ->groupBy('country')
            ->get();

            $usersByGender = DB::table('users')
            ->select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

            $usersByAgegroup = DB::table('users')
            ->select('age_group', DB::raw('count(*) as count'))
            ->groupBy('age_group')
            ->get();
        
        return view('dashboard', compact('usersByCountry','usersByGender','usersByAgegroup','payment_requests','userlist','admin_balance','liability','users', 'task_completed','task_completed_lastmonth','all_users','pending_payment'));
    }

    // Group users by country
    



    //campaigns
    public function campaigns(){
        return view('Campaigns');
    }

    public function loginpage(){
        return view('welcome');
    }

    public function login(Request $request) 
    {
        
        $request->validate([
        'email' => 'required|email',
        'password' => 'required'
        ]);
        $credentials = $request->only('email','password');
       
        if (Auth::attempt($credentials)) 
        {

            $userRole = Auth::user()->role;

        switch ($userRole) {
            case 'admin':
                return redirect()->intended(route('dashboard'));
                break;
          
            // Add more cases for other roles as needed
            default:
                return redirect()->route('login');
        }
            
           
        }
        return back()->withErrors([
            'login_error' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email', 'remember'));
        
        }

        public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    

    
}
