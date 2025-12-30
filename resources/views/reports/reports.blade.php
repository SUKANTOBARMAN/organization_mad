@extends('layouts.app')

@section('title', 'Reports & Publications')

@section('content')

<section class="reports-section">
    <div class="reports-container">
        <h2>Reports & Publications</h2>

        <!-- Report Cards -->
        <div class="report-cards">
            @forelse($reports as $report)
                <div class="report-card">
                    <h3>{{ $report['title'] }}</h3>
                    <p class="summary">{{ $report['summary'] }}</p>
                    <div class="meta">
                        <span>Type: {{ $report['type'] }}</span>
                        <span>Published: {{ date('F d, Y', strtotime($report['publish_date'])) }}</span>
                        <span>Author: {{ $report['author'] }}</span>
                    </div>
                    <a href="{{ asset($report['file_url']) }}" class="btn-download" target="_blank">Download PDF</a>
                </div>
            @empty
                <p>No reports found.</p>
            @endforelse
        </div>

    </div>
</section>

@endsection
