<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate();

        return view('users.index', compact('users'));
    }

    public function view(User $user){

        return view('users.view', compact('user'));
    }

    public function create(){

        return view('users.new');
    }

    public function store(Request $request){
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
        ]);

        $user = User::create(
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(str()->random()),
                'is_notifiable' => !empty($request->is_notifiable) ? true : false,
            ]
        );

        $user -> notify(new UserCreated($user));

        notify()->success("Felhasználó sikeresen létrehozva!");

        return redirect(route('users.index'));
    }

    public function update(Request $request,User $user){
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update(
            [
                'name' => $request->name,
                'email' => $request->email,
                'is_notifiable' => !empty($request->is_notifiable) ? true : false,
            ]
        );

        notify()->success("Felhasználó sikeresen módosítva!");

        return redirect(route('users.index'));
    }

    public function destroy(User $user){
        if (auth()->user()->id == $user->id) {

            notify()->error("Saját felhasználó nem törölhető!");
    
            return redirect(route('users.index'));
        }

        if (count(User::all())==1) {

            notify()->error("A rendszerben lévő utolsó felhasználó nem törölhető!");
    
            return redirect(route('users.index'));
        }

        $user->delete();

        notify()->success("Felhasználó sikeresen törölve!");

        return redirect(route('users.index'));

    }
}
