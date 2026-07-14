@extends('backend.component.layout')
@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
  <!-- Navbar -->
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
    <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('backend.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('backend.careers.index') }}">Careers</a></li>
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Edit</li>
        </ol>
        <h6 class="font-weight-bolder mb-0">Edit Career</h6>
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
  <!-- End Navbar -->

  <div class="container-fluid py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header pb-0">
            <h6 class="mb-0">Edit Career</h6>
          </div>
          <div class="card-body">

            @if($errors->any())
              <div class="alert alert-danger text-white" role="alert">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('backend.careers.update', $career) }}">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label class="form-label text-xs text-uppercase font-weight-bolder">Category</label>
                <input type="text" name="category"
                       class="form-control @error('category') is-invalid @enderror"
                       value="{{ old('category', $career->category) }}" required>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="mb-3">
                <label class="form-label text-xs text-uppercase font-weight-bolder">Type</label>
                <input type="text" name="type"
                       class="form-control @error('type') is-invalid @enderror"
                       value="{{ old('type', $career->type) }}" required>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="mb-3">
                <label class="form-label text-xs text-uppercase font-weight-bolder">Location</label>
                <input type="text" name="location"
                       class="form-control @error('location') is-invalid @enderror"
                       value="{{ old('location', $career->location) }}" required>
                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="mb-3">
                <label class="form-label text-xs text-uppercase font-weight-bolder">Description</label>
                <textarea name="description" rows="5"
                          class="form-control @error('description') is-invalid @enderror"
                          required>{{ old('description', $career->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="mb-4">
                <label class="form-label text-xs text-uppercase font-weight-bolder">Status</label>
                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                  <option value="1" {{ old('status', $career->status) == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status', $career->status) == 0 ? 'selected' : '' }}>Inactive</option>
                  <option value="2" {{ old('status', $career->status) == 2 ? 'selected' : '' }}>Deleted</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm mb-0" style="background: #021e47; color:#fff;">
                  <i class="fas fa-save me-1"></i> Save Changes
                </button>
                <a href="{{ route('backend.careers.index') }}" class="btn btn-sm btn-outline-secondary mb-0">
                  Cancel
                </a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
