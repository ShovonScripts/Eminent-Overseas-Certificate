@extends('layouts.admin')

@section('title', 'Certificates')
@section('eyebrow', 'Issuing & Management')

@section('topbar_actions')
    <a class="btn btn-secondary" href="{{ route('admin.certificates.import.form') }}">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
        <span>Import CSV</span>
    </a>
    <a class="btn btn-primary" href="{{ route('admin.certificates.create') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        <span>New Certificate</span>
    </a>
@endsection

@section('content')
    <livewire:admin.certificate-table />
@endsection
