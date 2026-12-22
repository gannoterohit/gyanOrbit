<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ActivityLog::class);

        $search = trim($request->string('q')->toString());
        $like = '%'.addcslashes($search, '%_\\').'%';

        $activities = ActivityLog::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($like) {
                $query->where(function ($query) use ($like) {
                    $query->where('action', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity.index', [
            'activities' => $activities,
            'search' => $search,
        ]);
    }
}
