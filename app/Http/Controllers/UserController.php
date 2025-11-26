<?php

namespace App\Http\Controllers;

use app\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function destroy(User $user)
    {
        if(!auth()->user()->isAdmin()) {
            abort(433, 'Anda tidak berhak menghapus user.');
        }

        if($user->id === auth()->id()) {
            return back()->with('error', 'Admin tidak bisa menghapus dirinya sendiri.');
        }

        $user->delete();
        return back()->with('seccess', 'User berhasil dihapus!');
    }
}
