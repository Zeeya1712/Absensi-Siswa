<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,siswa'],
            'nis' => ['nullable', 'required_if:role,siswa'],
            'class' => ['nullable', 'required_if:role,siswa'],
            'gender' => ['nullable', 'required_if:role,siswa', 'in:L,P'],
        ]);

        $studentId = null;
        if ($request->role === 'siswa') {
            $student = \App\Models\Student::where('nis', $request->nis)->first();
            
            if (!$student) {
                $student = \App\Models\Student::create([
                    'nis' => $request->nis,
                    'name' => $request->name,
                    'class' => $request->class,
                    'gender' => $request->gender ?? 'L',
                ]);
            }
            
            $studentId = $student->id;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'student_id' => $studentId,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
