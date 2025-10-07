<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Rules\VerifyUserPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request, User $user): View
    {
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'username' => 'required|string|max:80|unique:users,username,' . $user->id,
            'email' => 'required|string|lowercase|email|max:255|unique:users,email,' . $user->id,
            'role' => 'nullable'
        ]);

        $user->update($validatedData);

        return redirect()->route('headOperator.home')->with(['message' => "Profile Updated"]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $user = $request->user();

        $status = Password::broker()->sendResetLink(
            ['email' => $user->email]
        );

        if ($status == Password::RESET_LINK_SENT) {
            return redirect()->route('resetPasswordSent')
                ->with('status', __($status))
                ->with('sent_to_email', $user->email);
        }

        return back()->withErrors(['email' => __($status)]);
    }

    public function resetPasswordSent(User $user)
    {
        if (!session()->has('sent_to_email')) {
            abort(419);
        }

        return view('auth.reset-password-sent');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return back()->with('error_modal_id', $user->id)
                ->withErrors(['password' => "You can't delete your own account"], 'userDeletion');
        }

        try {
            $request->validateWithBag('userDeletion', [
                'password' => ['required', new VerifyUserPassword($user)],
            ]);
        } catch (ValidationException $e) {
            return back()->with('error_modal_id', $user->id)
                ->withErrors($e->errors(), 'userDeletion');
        }

        $userName = $user->username;

        $user->delete();

        return redirect()->route('headOperator.home')->with(['message' => $userName . ' account has been deleted']);
    }
}
