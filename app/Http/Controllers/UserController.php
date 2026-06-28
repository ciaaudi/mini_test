<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('users.create', [
            'user' => new User,
        ]);
    }

    public function store(StoreUserRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        User::query()->create($data);

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('User has been created successfully.', route('users.index'));
        }

        return to_route('users.index')->with('success', 'User has been created successfully.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('User has been updated successfully.', route('users.index'));
        }

        return to_route('users.index')->with('success', 'User has been updated successfully.');
    }

    public function destroy(User $user): JsonResponse|RedirectResponse
    {
        if (auth()->id() === $user->id) {
            $message = 'You cannot delete your own user account.';

            return request()->expectsJson()
                ? $this->ajaxError($message)
                : back()->with('error', $message);
        }

        try {
            $user->delete();

            if (request()->expectsJson()) {
                return $this->ajaxSuccess('User has been deleted successfully.', route('users.index'));
            }

            return to_route('users.index')->with('success', 'User has been deleted successfully.');
        } catch (Throwable) {
            $message = 'User could not be deleted. Please try again.';

            return request()->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->with('error', $message);
        }
    }
}
