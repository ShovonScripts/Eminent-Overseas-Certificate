@extends('layouts.admin')

@php($isEdit = $certificate->exists)

@section('title', $isEdit ? 'Edit certificate' : 'New certificate')
@section('eyebrow', 'Certificates')

@section('topbar_actions')
    @if ($isEdit)
        <a class="btn btn-secondary" href="{{ route('certificates.preview', $certificate) }}" target="_blank" rel="noopener">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            <span>Preview PDF</span>
        </a>
    @endif
    <a class="btn btn-ghost" href="{{ route('admin.certificates.index') }}">&larr; Back to list</a>
@endsection

@section('content')
    <livewire:admin.certificate-form
        :certificate="$certificate"
        :courses="$courses"
        :instructors="$instructors"
    />
@endsection

@push('scripts')
    @include('admin.certificates._form-styles')

    <script>
        (() => {
            document.addEventListener('click', (event) => {
                const navBtn = event.target.closest('.next-step-btn, .prev-step-btn');
                if (!navBtn) return;
                const targetId = navBtn.dataset.next || navBtn.dataset.prev;
                const el = targetId ? document.getElementById(targetId) : null;
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });

            const stepCards = document.querySelectorAll('.form-section-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.id;
                    document.querySelectorAll('.form-step').forEach((link) => {
                        const isActive = link.getAttribute('href') === `#${id}`;
                        link.classList.toggle('active', isActive);
                        if (isActive) link.setAttribute('aria-current', 'step');
                        else link.removeAttribute('aria-current');
                    });
                });
            }, { rootMargin: '-20% 0px -60% 0px' });

            stepCards.forEach((card) => observer.observe(card));

            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                    e.preventDefault();
                    document.getElementById('certificate-form')?.requestSubmit();
                }
            });
        })();
    </script>
@endpush
