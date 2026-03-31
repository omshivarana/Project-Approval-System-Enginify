<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    private function getProjectsQuery()
    {
        $query = Project::join('users', 'projects.user_id', '=', 'users.id')
            ->select('projects.*', 'users.name as user_name');

        // Role check
        if (Auth::user()->role != 'admin') {
            $query->where('projects.user_id', Auth::id());
        }

        return $query;
    }

    public function index()
    {
        return view('backend.layouts.project-submit-form');
    }

    public function store(Request $request)
    {

        //  Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        //  File Upload
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('projects', 'public');
        }

        //  Store Data
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'file' => $filePath,
            'status' => 'pending', // By default
            'user_id' => Auth::id(),
        ]);

        //  Redirect
        return redirect()->back()->with('success', 'Project submitted successfully');
    }

    public function projectListing()
    {
        $projects = $this->getProjectsQuery()->get();

        return view('backend.layouts.project-listing', compact('projects'));
    }


    public function projectListingPending()
    {
        $projects = $this->getProjectsQuery()
            ->where('projects.status', 'pending')
            ->get();

        return view('backend.layouts.project-listing', compact('projects'));
    }

    public function projectListingApproved()
    {
        $projects = $this->getProjectsQuery()
            ->where('projects.status', 'approved')
            ->get();

        return view('backend.layouts.project-listing', compact('projects'));
    }


    public function projectListingRejected()
    {
        $projects = $this->getProjectsQuery()
            ->where('projects.status', 'rejected')
            ->get();

        return view('backend.layouts.project-listing', compact('projects'));
    }



    public function dashboard()
    {
        $user = auth()->user();

        if ($user->role == 'admin') {
            // Admin: sabka data
            $total = Project::count();
            $pending = Project::where('status', 'pending')->count();
            $approved = Project::where('status', 'approved')->count();
            $rejected = Project::where('status', 'rejected')->count();
        } else {
            // User: sirf apna data
            $total = Project::where('user_id', $user->id)->count();
            $pending = Project::where('user_id', $user->id)->where('status', 'pending')->count();
            $approved = Project::where('user_id', $user->id)->where('status', 'approved')->count();
            $rejected = Project::where('user_id', $user->id)->where('status', 'rejected')->count();
        }

        // percentage
        $pendingPercent = $total ? round(($pending / $total) * 100) : 0;
        $approvedPercent = $total ? round(($approved / $total) * 100) : 0;
        $rejectedPercent = $total ? round(($rejected / $total) * 100) : 0;

        return view('backend.layouts.dashboard', compact(  // ✅ view bhi fix kiya
            'total',
            'pending',
            'approved',
            'rejected',
            'pendingPercent',
            'approvedPercent',
            'rejectedPercent'
        ));
    }


    public function updateStatus(Request $request, $id = null)
    {
        $projectId = $id ?? $request->project_id;

        $project = Project::findOrFail($projectId);

        // Reject case → reason required
        if ($request->status == 'rejected' && !$request->reason) {
            return back()->with('error', 'Reason is required!');
        }

        $project->status = $request->status;

        if ($request->status == 'rejected') {
            $project->reason = $request->reason;
        }

        $project->save();

        return back()->with('success', 'Status updated successfully');
    }


    public function bulkUpdate(Request $request)
    {
        $ids = $request->ids;
        $status = $request->status;

        if (!$ids || count($ids) == 0) {
            return response()->json(['message' => 'No projects selected'], 400);
        }

        Project::whereIn('id', $ids)->update([
            'status' => $status
        ]);

        return response()->json(['message' => 'Bulk update successful']);
    }
}
