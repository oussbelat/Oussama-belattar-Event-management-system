<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class NewAuthController extends Controller
{
    // ---------------- Sign Up ----------------
    public function showSignUp() {
        return view('signup');
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:utilisateur,organisateur',
            'password' => 'required|string|min:6',
        ]);


        $role = in_array($request->role, ['utilisateur','organisateur']) ? $request->role : 'utilisateur';

        User::create([
            'name' => trim($request->name),
            'email' => trim($request->email),
            'role' => $role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('signin')->with('success', 'Account created! Please sign in.');
    }

    //  Sign In 
    public function showSignIn() {
        return view('signin');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = trim($request->email);
        $password = trim($request->password);

        // Find user by email
        $user = User::where('email', $email)->first();
        if ($user && Hash::check($password, $user->password)) {
            session([
                'user_id' => $user->id,
                'role' => $user->role,
                'name' => $user->name
            ]);

            // Redirect 
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'utilisateur':
                    return redirect()->route('user.dashboard');
                case 'organisateur':
                    return redirect()->route('organisateur.dashboard');
                default:
                    return redirect()->route('signin')->with('error', 'Invalid role!');
            }
        }

        return back()->with('error', 'Invalid credentials!');
    }

    // Logout 
    public function logout(Request $request)
    {
        try {
           
            \Log::info('Logout attempt', [
                'user_id' => session('user_id'),
                'session_id' => session()->getId()
            ]);

            
            $request->session()->flush();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

           // HADA DLT COOKIES 
            if ($request->hasCookie('laravel_session')) {
                \Cookie::queue(\Cookie::forget('laravel_session'));
            }

            \Log::info('Logout successful');

            // Redirect to home page 
            return redirect()->route('hello')->with('success', 'You have been logged out successfully!');

        } catch (\Exception $e) {
            \Log::error('Logout failed', ['error' => $e->getMessage()]);

          
            return redirect()->route('hello')->with('info', 'Session ended.');
        }
    }

    //Dashboard 
    public function userDashboard()
    {
        if (session('role') !== 'utilisateur') {
            return redirect()->route('signin')->with('error', 'Unauthorized access!');
        }

        
        $user = User::with(['participations' => function($query) {
            $query->with(['event' => function($eventQuery) {
                $eventQuery->with('user'); 
            }])->orderBy('created_at', 'desc');
        }])->find(session('user_id'));

        
        if (session('dashboard_refresh') || session('force_dashboard_refresh')) {
            $user->refresh();
            $user->load(['participations' => function($query) {
                $query->with(['event' => function($eventQuery) {
                    $eventQuery->with('user');
                }])->orderBy('created_at', 'desc');
            }]);
            session()->forget(['dashboard_refresh', 'force_dashboard_refresh']);
        }

        
        \Log::info('User dashboard loaded', [
            'user_id' => $user->id,
            'participations_count' => $user->participations->count(),
            'last_participation_id' => session('last_participation_id')
        ]);

        return view('user', ['user' => $user]);
    }

    public function organisateurDashboard()
    {
        if (session('role') !== 'organisateur') {
            return redirect()->route('signin')->with('error', 'Unauthorized access!');
        }

   
        $user = User::with(['events.participations.user', 'notifications'])->find(session('user_id'));
        return view('organisateur', ['user' => $user]);
    }

    public function adminDashboard()
    {
        if (session('role') !== 'admin') {
            return redirect()->route('signin')->with('error', 'Unauthorized access!');
        }

       
        $stats = [
            'total_events' => \App\Models\Event::count(),
            'pending_events' => \App\Models\Event::where('status', 'under_review')->count(),
            'approved_events' => \App\Models\Event::where('status', 'approved')->count(),
            'rejected_events' => \App\Models\Event::where('status', 'rejected')->count(),
            'total_users' => \App\Models\User::count(),
            'total_participations' => \App\Models\EventParticipation::count(),
            'total_revenue' => \App\Models\EventParticipation::where('type', 'paid')->sum('amount_paid'),
        ];

        return view('admin', compact('stats'));
    }
}
