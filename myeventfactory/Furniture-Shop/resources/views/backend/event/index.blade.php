@extends('backend.layouts.master')
@section('title', 'Admin | Event Pages')
@section('main-content')
<div class="container-fluid">
    @include('backend.layouts.notification')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Event Pages</h1>
        <a href="{{ route('event-pages.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Add Event Page
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Event Pages</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Packages</th>
                            <th>Gallery</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-info">{{ $page->type }}</span>
                            </td>
                            <td>{{ $page->title }}</td>
                            <td>{{ count($page->packages ?? []) }} package(s)</td>
                            <td>{{ count($page->gallery ?? []) }} image(s)</td>
                            <td>
                                @if($page->status === 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('event-pages.edit', $page->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('event-pages.destroy', $page->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this event page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                                @php
                                    $frontendRoute = str_replace(' ', '-', strtolower($page->type));
                                @endphp
                                <a href="{{ url('/' . $page->type) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No event pages yet. <a href="{{ route('event-pages.create') }}">Create one now</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
