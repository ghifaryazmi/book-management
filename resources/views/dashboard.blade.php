@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 style="font-size:1.8rem;font-weight:700;margin-bottom:2rem;color:#f1f5f9">📊 Dashboard</h1>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-bottom:2rem">
    <div class="card" style="border-left:4px solid #38bdf8">
        <div style="font-size:.85rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em">Publishers</div>
        <div style="font-size:2.5rem;font-weight:700;color:#38bdf8">{{ $stats['publishers'] }}</div>
    </div>
    <div class="card" style="border-left:4px solid #818cf8">
        <div style="font-size:.85rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em">Authors</div>
        <div style="font-size:2.5rem;font-weight:700;color:#818cf8">{{ $stats['authors'] }}</div>
    </div>
    <div class="card" style="border-left:4px solid #34d399">
        <div style="font-size:.85rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em">Books</div>
        <div style="font-size:2.5rem;font-weight:700;color:#34d399">{{ $stats['books'] }}</div>
    </div>
</div>
<div class="card">
    <h2 style="font-size:1.1rem;font-weight:600;color:#f1f5f9;margin-bottom:1rem">⚡ Quick Navigation</h2>
    <div style="display:flex;gap:1rem;flex-wrap:wrap">
        <a href="{{ url('publishers') }}" class="btn btn-primary">🏢 Manage Publishers</a>
        <a href="{{ url('authors') }}" class="btn btn-primary">✍️ Manage Authors</a>
        <a href="{{ url('books') }}" class="btn btn-primary">📖 Manage Books</a>
        <a href="{{ route('api.docs') }}" target="_blank" class="btn" style="background:#334155;color:#94a3b8">📄 API
            Documentation</a>
    </div>
</div>
@endsection