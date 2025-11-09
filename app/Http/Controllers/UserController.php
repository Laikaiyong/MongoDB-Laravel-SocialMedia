<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load(['posts' => function($q) {
            $q->orderBy('created_at', 'desc')->limit(10);
        }]);

        $isFollowing = in_array(
            $user->_id,
            auth()->user()->following_ids ?? []
        );

        return view('users.show', compact('user', 'isFollowing'));
    }

    public function profile()
    {
        $user = auth()->user();
        $posts = Post::where('user_id', $user->_id)
                     ->orderBy('created_at', 'desc')
                     ->simplePaginate(10);

        return view('users.profile', compact('user', 'posts'));
    }

    public function editProfile()
    {
        $user = auth()->user();
        return view('users.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'sometimes|string|max:100',
            'bio' => 'sometimes|string|max:500',
            'website' => 'sometimes|url',
            'location' => 'sometimes|string|max:100',
        ]);

        $user = auth()->user();
        $user->update([
            'profile' => array_merge($user->profile, $validated),
        ]);

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully!');
    }

    public function toggleFollow(User $targetUser)
    {
        $currentUser = auth()->user();

        if (!$currentUser) {
            return redirect()->route('login')->with('error', 'Please log in to follow users');
        }

        if ($currentUser->_id === $targetUser->_id) {
            return back()->with('error', 'Cannot follow yourself');
        }

        $isFollowing = in_array(
            $targetUser->_id,
            $currentUser->following_ids ?? []
        );

        // Ensure stats arrays are initialized
        $currentStats = $currentUser->stats ?? [];
        $targetStats = $targetUser->stats ?? [];

        if (!isset($currentStats['following_count'])) {
            $currentStats['following_count'] = 0;
        }
        if (!isset($targetStats['followers_count'])) {
            $targetStats['followers_count'] = 0;
        }

        if ($isFollowing) {
            // Unfollow
            $followingIds = $currentUser->following_ids ?? [];
            $key = array_search($targetUser->_id, $followingIds);
            if ($key !== false) {
                unset($followingIds[$key]);
                $followingIds = array_values($followingIds); // Re-index array
            }

            $currentUser->update([
                'following_ids' => $followingIds,
                'stats' => array_merge($currentStats, [
                    'following_count' => max(0, $currentStats['following_count'] - 1),
                ]),
            ]);

            $targetUser->update([
                'stats' => array_merge($targetStats, [
                    'followers_count' => max(0, $targetStats['followers_count'] - 1),
                ]),
            ]);
        } else {
            // Follow
            $followingIds = $currentUser->following_ids ?? [];
            if (!in_array($targetUser->_id, $followingIds)) {
                $followingIds[] = $targetUser->_id;
            }

            $currentUser->update([
                'following_ids' => $followingIds,
                'stats' => array_merge($currentStats, [
                    'following_count' => $currentStats['following_count'] + 1,
                ]),
            ]);

            $targetUser->update([
                'stats' => array_merge($targetStats, [
                    'followers_count' => $targetStats['followers_count'] + 1,
                ]),
            ]);
        }

        // Refresh the target user to ensure updated stats are reflected when redirecting back
        $targetUser->refresh();
        // Update the authenticated user's session to reflect changes
        auth()->setUser($currentUser->refresh());

        return back()->with('success', $isFollowing ? 'Unfollowed!' : 'Followed!');
    }

    public function search(Request $request)
    {
        $query = $request->query('q');
        $users = [];
        $currentUser = auth()->user();
        $currentUserId = $currentUser ? [$currentUser->_id] : [];

        if ($query && strlen($query) >= 2) {
            $users = User::where('username', 'like', '%' . $query . '%')
                        ->orWhere('profile.full_name', 'like', '%' . $query . '%')
                        ->limit(20)
                        ->get();

            // Filter out only current user from search results
            if ($currentUser) {
                $users = $users->filter(function($user) use ($currentUserId) {
                    return !in_array($user->_id, $currentUserId);
                })->values();
            }
        } else {
            // Suggest users that current user is not following (or all users if not logged in)
            if ($currentUser) {
                $currentUserId = $currentUser ? [$currentUser->_id] : [];
                $users = User::whereNotIn('_id', $currentUserId)
                            ->limit(12)
                            ->get();
            } else {
                $users = User::limit(12)->get();
            }
        }

        return view('users.search', compact('users', 'query'));
    }
}
