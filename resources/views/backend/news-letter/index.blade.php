@extends('backend.component.layout')

@section('content')
<style>
  .action-icon-btn {
    width: 38px;
    height: 32px;
    vertical-align: middle;
    margin-bottom: 0 !important;
    border-radius: 8px;
    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.15);
  }

  .action-icon-btn i {
    vertical-align: middle;
  }

  .action-icon-form {
    margin-bottom: 0 !important;
  }
</style>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
    <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('backend.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Newsletter</li>
        </ol>
        <h6 class="font-weight-bolder mb-0">Newsletter</h6>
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
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Newsletter Subscribers</h6>
            <div class="d-flex gap-3">
                <a href="{{ route('backend.newsletters.export') }}" class="btn btn-sm btn-outline-secondary" title="Export as CSV">
                <i class="fa fa-download me-2"></i>Export CSV
              </a>
              {{-- <span class="badge bg-gradient-info">{{ $newsletters->total() }} Total</span> --}}
              {{-- <a href="{{ route('backend.newsletters.export') }}" class="btn btn-sm btn-outline-secondary" title="Export as CSV">
                <i class="fa fa-download me-2"></i>Export CSV
              </a> --}}
            </div>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table class="table align-items-center mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subscribed Date</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($newsletters as $newsletter)
                  <tr>
                    <td class="ps-4">
                      <p class="text-xs font-weight-bold mb-0">{{ $newsletters->firstItem() + $loop->index }}</p>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">{{ $newsletter->email }}</p>
                    </td>
                    <td class="align-middle text-center">
                      <p class="text-xs mb-0">{{ $newsletter->created_at->format('M d, Y') }}</p>
                    </td>
                    <td class="align-middle text-center">
                      <div class="d-inline-flex align-items-center gap-2">
                        <form method="POST" action="{{ route('backend.newsletters.destroy', $newsletter) }}" class="d-inline action-icon-form" onsubmit="return confirm('Delete this subscriber?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                                  class="btn btn-sm action-icon-btn btn-danger d-inline-flex align-items-center justify-content-center"
                                  title="Delete">
                            <i class="fa fa-trash"></i>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center text-secondary py-4">No newsletter subscribers yet.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            @if($newsletters->hasPages())
            <div class="px-4 pt-3">
              {{ $newsletters->links() }}
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
