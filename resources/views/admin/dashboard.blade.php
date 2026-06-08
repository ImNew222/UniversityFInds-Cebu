@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Dashboard</div>
    <div class="card-body">
        <p>Welcome back, <strong>{{ Auth::user()->name }}</strong>!</p>

        <div class="row" style="display:flex;gap:16px;flex-wrap:wrap;margin:20px 0;">
            <div class="stat-card" style="flex:1;min-width:180px;background:#007bff;color:#fff;padding:20px;border-radius:8px;">
                <div style="font-size:2rem;font-weight:800;">{{ \App\Models\School::count() }}</div>
                <div>Schools</div>
                <a href="{{ route('admin.schools.index') }}" style="color:rgba(255,255,255,0.8);font-size:0.85rem;">Manage →</a>
            </div>
            <div class="stat-card" style="flex:1;min-width:180px;background:#10b981;color:#fff;padding:20px;border-radius:8px;">
                <div style="font-size:2rem;font-weight:800;">{{ \App\Models\Program::count() }}</div>
                <div>Programs</div>
                <a href="{{ route('admin.programs.index') }}" style="color:rgba(255,255,255,0.8);font-size:0.85rem;">Manage →</a>
            </div>
            <div class="stat-card" style="flex:1;min-width:180px;background:#f59e0b;color:#fff;padding:20px;border-radius:8px;">
                <div style="font-size:2rem;font-weight:800;">{{ \App\Models\Requirement::count() }}</div>
                <div>Requirements</div>
                <a href="{{ route('admin.requirements.index') }}" style="color:rgba(255,255,255,0.8);font-size:0.85rem;">Manage →</a>
            </div>
            <div class="stat-card" style="flex:1;min-width:180px;background:#6366f1;color:#fff;padding:20px;border-radius:8px;">
                <div style="font-size:2rem;font-weight:800;">{{ \App\Models\User::count() }}</div>
                <div>Users</div>
                <a href="{{ route('admin.users.index') }}" style="color:rgba(255,255,255,0.8);font-size:0.85rem;">Manage →</a>
            </div>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('admin.schools.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Add School</a>
            <a href="{{ route('admin.programs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Program</a>
            <a href="{{ route('schools.index') }}" class="btn btn-secondary" target="_blank"><i class="fas fa-globe"></i> View Public Site</a>
        </div>
    </div>
</div>
@endsection
