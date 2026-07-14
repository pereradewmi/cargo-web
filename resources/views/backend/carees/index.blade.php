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
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Careers</li>
        </ol>
        <h6 class="font-weight-bolder mb-0">Careers</h6>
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
            <h6 class="mb-0">Careers</h6>
            <a href="{{ route('backend.careers.create') }}" class="btn btn-sm mb-0" style="background: #021e47; color: #fff;">
              <i class="fas fa-plus me-1"></i> Add New Opening
            </a>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table class="table align-items-center mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($careers as $career)
                  <tr>
                    <td class="ps-4">
                      <p class="text-xs font-weight-bold mb-0">{{ $careers->firstItem() + $loop->index }}</p>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">{{ $career->category }}</p>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">{{ $career->type }}</p>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">{{ $career->location }}</p>
                    </td>
                    <td class="align-middle text-center">
                      @if($career->status == 1)
                        <span class="badge badge-sm bg-gradient-success">Active</span>
                      @elseif($career->status == 0)
                        <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                      @else
                        <span class="badge badge-sm bg-gradient-danger">Deleted</span>
                      @endif
                    </td>
                    <td class="align-middle text-center">
                      <div class="d-inline-flex align-items-center gap-2">
                        <form method="POST" action="{{ route('backend.careers.toggle-status', $career) }}" class="d-inline action-icon-form">
                          @csrf
                          @method('PATCH')
                          <button type="submit"
                                  class="btn btn-sm action-icon-btn {{ $career->status == 1 ? 'btn-success' : 'btn-secondary' }} d-inline-flex align-items-center justify-content-center"
                                  title="{{ $career->status == 1 ? 'Set Inactive' : 'Set Active' }}">
                            <i class="fa {{ $career->status == 1 ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                          </button>
                        </form>

                        <a href="{{ route('backend.careers.edit', $career) }}"
                           class="btn btn-sm action-icon-btn btn-info d-inline-flex align-items-center justify-content-center"
                           title="Edit">
                          <i class="fa fa-edit"></i>
                        </a>

                        <form method="POST" action="{{ route('backend.careers.destroy', $career) }}" class="d-inline action-icon-form" onsubmit="return confirm('Mark this career as deleted?')">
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
                    <td colspan="6" class="text-center text-secondary py-4">No careers found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            @if($careers->hasPages())
            <div class="px-4 pt-3">
              {{ $careers->links() }}
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection