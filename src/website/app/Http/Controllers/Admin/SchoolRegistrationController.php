<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolRegistration;
use Illuminate\Contracts\View\View;

class SchoolRegistrationController extends Controller
{
    /**
     * Display all school registrations.
     */
    public function index(): View
    {
        // Only administrators can manage registrations.
        abort_unless(auth()->user()?->isAdmin(), 403);

        $registrations = SchoolRegistration::with([
            'school',
            'tournament',
        ])
            ->latest('registered_at')
            ->paginate(10);

        return view('admin.school-registrations.index', compact('registrations'));
    }
}
