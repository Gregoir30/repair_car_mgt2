<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use App\Models\Vehicule;
use App\Models\Technicien;
use App\Models\Reparation;
use App\Models\Piece;
use App\Models\Competence;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'clients' => Client::count(),
            'vehicules' => Vehicule::count(),
            'techniciens' => Technicien::count(),
            'reparations' => Reparation::count(),
            'pieces' => Piece::count(),
            'competences' => Competence::count(),
        ];

        // Get recent activities
        $recentVehicules = Vehicule::latest()->take(5)->get();
        $recentReparations = Reparation::latest()->take(5)->get();
        $recentClients = Client::latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recentVehicules', 'recentReparations', 'recentClients'));
    }

    public function welcome()
    {
        return view('welcome');
    }

    public function profile()
    {
        return view('auth.profile');
    }
}