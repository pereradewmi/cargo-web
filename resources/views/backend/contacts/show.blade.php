@extends('backend.component.layout')

@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
    <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('backend.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('backend.contacts.index') }}">Contact Messages</a></li>
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Message Detail</li>
        </ol>
        <h6 class="font-weight-bolder mb-0">Message from {{ $contact->name }}</h6>
      </nav>
      <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
        <ul class="navbar-nav ms-auto justify-content-end">
          @auth
          <li class="nav-item d-flex align-items-center">
            <form method="POST" action="{{ route('backend.logout') }}" class="mb-0">
              @csrf
              <button type="submit" class="nav-link text-body font-weight-bold px-0 border-0 bg-transparent">
                <i class="fa fa-sign-out-alt me-sm-1"></i>
                <span class="d-sm-inline d-none">Logout</span>
              </button>
            </form>
          </li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid py-4">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="row">
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="mb-0">Message Details</h6>
              <span class="badge {{ $contact->status === 1 ? 'bg-gradient-warning' : 'bg-gradient-success' }}">
                {{ $contact->status === 1 ? 'Unread' : 'Read' }}
              </span>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Name</label>
                <p class="text-sm font-weight-bold">{{ $contact->name }}</p>
              </div>
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Email</label>
                <p class="text-sm font-weight-bold">
                  <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                </p>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Phone</label>
                <p class="text-sm font-weight-bold">
                  @if($contact->phone)
                    <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </p>
              </div>
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Company</label>
                <p class="text-sm font-weight-bold">{{ $contact->company ?? '-' }}</p>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Type</label>
                <p class="text-sm font-weight-bold">{{ $contact->type ?? '-' }}</p>
              </div>
              <div class="col-md-6">
                <label class="text-muted text-xs font-weight-bold">Received</label>
                <p class="text-sm font-weight-bold">{{ $contact->created_at->format('M d, Y h:i A') }}</p>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <label class="text-muted text-xs font-weight-bold">Message</label>
                <div class="p-3 bg-light border rounded">
                  <p class="text-sm mb-0" style="white-space: pre-wrap;">{{ $contact->description }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card">
          <div class="card-header pb-0">
            <h6 class="mb-0">Actions</h6>
          </div>
          <div class="card-body">
            <div class="d-grid gap-2">
              <form method="POST" action="{{ route('backend.contacts.toggle-status', $contact) }}" class="mb-2">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm {{ $contact->status === 1 ? 'btn-warning' : 'btn-info' }} w-100">
                  <i class="fa {{ $contact->status === 1 ? 'fa-envelope-open' : 'fa-envelope' }} me-1"></i>
                  {{ $contact->status === 1 ? 'Mark as Read' : 'Mark as Unread' }}
                </button>
              </form>

              <a href="{{ route('backend.contacts.index') }}" class="btn btn-sm btn-secondary w-100">
                <i class="fa fa-arrow-left me-1"></i>
                Back to List
              </a>

              <form method="POST" action="{{ route('backend.contacts.destroy', $contact) }}" onsubmit="return confirm('Are you sure you want to delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger w-100">
                  <i class="fa fa-trash me-1"></i>
                  Delete Message
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
