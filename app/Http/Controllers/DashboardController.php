<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Rsvp;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $recentInvitations = $user->invitations()->with('theme')->latest()->limit(5)->get();
        $invitationIds = $user->invitations()->pluck('id');

        $stats = [
            'total_invitations' => $user->invitations()->count(),
            'published' => $user->invitations()->where('status', 'published')->count(),
            'total_rsvps' => Rsvp::whereIn('invitation_id', $invitationIds)->count(),
            'total_comments' => Comment::whereIn('invitation_id', $invitationIds)->count(),
            'total_guests' => 0,
        ];

        return view('dashboard.index', compact('recentInvitations', 'stats'));
    }

    public function messages(Request $request)
    {
        $user = $request->user();
        $invitationIds = $user->invitations()->pluck('id');

        $rsvps = Rsvp::whereIn('invitation_id', $invitationIds)
            ->with('invitation')
            ->latest()
            ->paginate(15, ['*'], 'rsvps_page');

        $comments = Comment::whereIn('invitation_id', $invitationIds)
            ->with('invitation')
            ->latest()
            ->paginate(15, ['*'], 'comments_page');

        return view('dashboard.messages', compact('rsvps', 'comments'));
    }

    public function themes(Request $request): View
    {
        $user = $request->user();
        $themes = Theme::where('is_active', true)
            ->orderByRaw("CASE WHEN tier = 'basic' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get()
            ->map(function (Theme $theme): array {
                $config = is_array($theme->theme_config)
                    ? $theme->theme_config
                    : (json_decode((string) $theme->theme_config, true) ?? []);
                $layout = $config['layout'] ?? 'vertical_stack';

                return [
                    'id' => $theme->id,
                    'name' => $theme->name,
                    'slug' => $theme->slug,
                    'description' => $theme->description,
                    'price' => $theme->price,
                    'tier' => $theme->tier,
                    'layout' => str_replace('_', ' ', (string) $layout),
                    'is_premium' => $theme->isPremium(),
                    'mockup_html' => view('partials.theme-phone-mockup', ['theme' => $theme, 'size' => 'catalog'])->render(),
                ];
            });

        $canStartNew = $user->canStartNewInvitation();

        return view('dashboard.themes', compact('themes', 'canStartNew'));
    }

    public function billing(Request $request): View
    {
        $user = $request->user();
        $invitations = $user->invitations()->with('theme')->latest()->get();
        $transactions = $user->transactions()->with('invitation')->latest()->paginate(10);

        return view('dashboard.billing', compact('user', 'invitations', 'transactions'));
    }

    public function help(): View
    {
        return view('dashboard.help');
    }
}
