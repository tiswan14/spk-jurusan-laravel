<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $users = User::with('student')
            ->where('role', 'user')
            ->latest()
            ->get();

        return view(
            'dashboard.siswa.index',
            compact('users'),
        );
    }
}