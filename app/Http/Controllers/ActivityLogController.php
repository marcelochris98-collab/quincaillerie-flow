<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as user_name', 'users.role as user_role')
            ->orderBy('activity_logs.created_at', 'desc');

        if ($request->filled('user_id')) {
            $query->where('activity_logs.user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('activity_logs.action', $request->action);
        }

        $logs  = $query->paginate(30);
        $users = DB::table('users')->orderBy('name')->get();

        return view('activity_logs.index', compact('logs', 'users'));
    }
}