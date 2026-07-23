<?php
namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UsersController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function profile()
    {
        $user = auth()->user();

        $profileData = [
            'id'            => $user->id,
            'user_id'       => $user->user_id,
            'name'          => $user->name,
            'email'         => $user->email,
            'avatar'        => $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/images/profile-34.jpeg'),
            'phone'         => $user->phone_number,
            'position'      => $user->position ?? 'Not Set',
            'department'    => $user->department ?? 'Not Set',
            'role'          => $user->role_name ?? 'User',
            'status'        => $user->status ?? 'Active',
            'join_date'     => $user->join_date ? \Carbon\Carbon::parse($user->join_date)->format('M d, Y') : 'N/A',
            'last_login'    => $user->last_login ? \Carbon\Carbon::parse($user->last_login)->diffForHumans() : 'Never',
            'line_manager'  => $user->line_manager ?? 'Not Assigned',
            'created_at'    => $user->created_at->format('M d, Y'),
        ];

        return view('users.profile', compact('profileData'));
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function accountSettings()
    {
        return view('users.account-settings');
    }

    public function datatable(Request $request)
    {
        return DataTables::of(User::query())

            ->addIndexColumn()

            ->addColumn('created_at', function ($user) {
                return $user->created_at->format('d M, Y g:i A');
            })

            ->addColumn('action', function ($user) {

                return '
                <div class="flex gap-4 items-center">

                    <button type="button"
                        onclick="editUser(' . $user->id . ')"
                        class="hover:text-info"
                        title="Edit User">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5">
                            <path opacity="0.5"
                                d="M22 10.5V12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2H13.5"
                                stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round"></path>

                            <path
                                d="M17.3009 2.80624L16.652 3.45506L10.6872 9.41993C10.2832 9.82394 10.0812 10.0259 9.90743 10.2487C9.70249 10.5114 9.52679 10.7957 9.38344 11.0965C9.26191 11.3515 9.17157 11.6225 8.99089 12.1646L8.41242 13.9L8.03811 15.0229C7.9492 15.2897 8.01862 15.5837 8.21744 15.7826C8.41626 15.9814 8.71035 16.0508 8.97709 15.9619L10.1 15.5876L11.8354 15.0091C12.3775 14.8284 12.6485 14.7381 12.9035 14.6166C13.2043 14.4732 13.4886 14.2975 13.7513 14.0926C13.9741 13.9188 14.1761 13.7168 14.5801 13.3128L20.5449 7.34795L21.1938 6.69914C22.2687 5.62415 22.2687 3.88124 21.1938 2.80624C20.1188 1.73125 18.3759 1.73125 17.3009 2.80624Z"
                                stroke="currentColor" stroke-width="1.5"></path>

                            <path opacity="0.5"
                                d="M16.6522 3.45508C16.6522 3.45508 16.7333 4.83381 17.9499 6.05034C19.1664 7.26687 20.5451 7.34797 20.5451 7.34797M10.1002 15.5876L8.4126 13.9"
                                stroke="currentColor" stroke-width="1.5"></path>
                        </svg>

                    </button>

                    <button type="button"
                        onclick="viewUser(' . $user->id . ')"
                        class="hover:text-primary"
                        title="View User">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg" class="w-5 h-5">
                            <path opacity="0.5"
                                d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                                stroke="currentColor" stroke-width="1.5"></path>

                            <path
                                d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                                stroke="currentColor" stroke-width="1.5"></path>
                        </svg>

                    </button>
                </div>';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.unique' => 'This email is already registered. Please use another.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user            = new User();
            $user->name      = $request->name;
            $user->email     = $request->email;
            $user->avatar    = $request->image;
            $user->join_date = Carbon::now();
            $user->role_name = 'User';
            $user->status    = 'Active';
            $user->password  = Hash::make($request->password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'User created successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user.',
            ], 500);
        }
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully.'
        ]);
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user.'
            ], 500);
        }
    }

}
