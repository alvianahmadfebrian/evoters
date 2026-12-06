<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EventAccountController extends Controller
{
    /**
     * Create a new event-scoped admin account for the given event.
     */
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.unique' => 'Username sudah digunakan akun lain.',
            'email.unique' => 'Email sudah terdaftar di sistem.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => trim($request->input('name')),
            'email' => strtolower(trim($request->input('email'))),
            'password' => Hash::make($request->input('password')),
            'role' => 'event_admin',
            'event_id' => $event->id,
        ]);

        return redirect()
            ->route('cms.events.show', $event->id)
            ->with('success', 'Akun panitia untuk event ini berhasil dibuat.');
    }

    /**
     * Delete an event-scoped admin account.
     */
    public function destroy(Event $event, User $account)
    {
        if ($account->role !== 'event_admin' || (int) $account->event_id !== (int) $event->id) {
            abort(403, 'Akun tidak valid untuk event ini.');
        }

        $account->delete();

        return redirect()
            ->route('cms.events.show', $event->id)
            ->with('success', 'Akun panitia event berhasil dihapus.');
    }
}
