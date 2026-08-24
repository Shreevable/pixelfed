<?php

namespace App\Http\Controllers\Admin;

use App\Media;
use App\MediaBlocklist;
use App\Profile;
use App\Report;
use App\Services\StatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

trait AdminMediaController
{
    public function media(Request $request)
    {
        $this->validate($request, [
            'layout' => [
                'nullable',
                'string',
                'min:1',
                'max:13',
                Rule::in(['grid', 'list', 'banned', 'addbanned']),
            ],
            'search' => 'nullable|string|min:1|max:20',
        ]);

        if ($request->filled('search')) {
            $profiles = Profile::where('username', 'like', '%'.$request->input('search').'%')->pluck('id')->toArray();
            $media = Media::whereHas('status')
                ->with('status')
                ->orderby('id', 'desc')
                ->whereIn('profile_id', $profiles)
                ->orWhere('mime', $request->input('search'))
                ->paginate(48);

            return view('admin.media.home', compact('media'));
        }

        if ($request->input('layout') == 'banned') {
            $media = MediaBlocklist::latest()->paginate(12);

            return view('admin.media.home', compact('media'));
        }

        $media = Media::whereNull('remote_url')->with('status')->orderby('id', 'desc')->simplePaginate(48);

        return view('admin.media.home', compact('media'));
    }

    public function mediaShow(Request $request, $id)
    {
        $media = Media::findOrFail($id);

        return view('admin.media.show', compact('media'));
    }

    public function mediaToggleCw(Request $request, $id)
    {
        $media = Media::with('status')->findOrFail($id);
        $status = $media->status;

        abort_if(! $status, 422, 'This media is not attached to a post.');

        $isNsfw = ! $status->is_nsfw;
        $status->is_nsfw = $isNsfw;
        $status->save();

        $media->is_nsfw = $isNsfw;
        $media->save();

        StatusService::del($status->id, true);

        return redirect()->back()->with('status', 'Content warning updated!');
    }

    public function mediaReport(Request $request, $id)
    {
        $media = Media::with('status')->findOrFail($id);
        $status = $media->status;

        abort_if(! $status, 422, 'This media is not attached to a post.');

        $admin = $request->user();

        $exists = Report::whereUserId($admin->id)
            ->whereObjectType('App\Status')
            ->whereObjectId($status->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'You have already flagged this post.');
        }

        $report = new Report;
        $report->profile_id = $admin->profile_id;
        $report->user_id = $admin->id;
        $report->object_id = $status->id;
        $report->object_type = 'App\Status';
        $report->reported_profile_id = $status->profile_id;
        $report->type = 'other';
        $report->save();

        return redirect()->back()->with('status', 'Post flagged for review!');
    }
}
