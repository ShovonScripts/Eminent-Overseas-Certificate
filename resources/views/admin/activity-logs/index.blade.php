@extends('layouts.admin')

@section('title', 'Admin Activity Log')
@section('eyebrow', 'Security & Audit Trail')

@section('topbar_actions')
    <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">&larr; Back to dashboard</a>
@endsection

@section('content')
    <livewire:admin.activity-log-table />
@endsection
