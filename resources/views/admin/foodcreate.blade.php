@extends('admin.layouts.app')
@section('content')
    <main class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Food</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="{{ route('admin-foods.index') }}"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">Tambah Menu Food</li>
					</ol>
				</nav>
			</div>
		</div>
		<!--end breadcrumb-->
		<h6 class="mb-0 text-uppercase">Tambah Menu Food</h6>
		<hr/>
		<div class="card">
			<div class="card-body">
				<form action="{{ route('admin-foods.store') }}" method="POST" enctype="multipart/form-data">
					@csrf

					<div class="mb-3">
						<label class="form-label fw-bold">Gambar</label>
						<input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar">
						@error('gambar')
							<div class="alert alert-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<div class="mb-3">
						<label class="form-label fw-bold">Nama</label>
						<input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama Menu Food">
						@error('nama')
							<div class="alert alert-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<div class="mb-3">
						<label class="form-label fw-bold">Kategori</label>
						<select class="form-select @error('kategori') is-invalid @enderror" name="kategori">
							<option value="" disabled selected>-- Pilih Kategori --</option>
							<option value="popcorn" {{ old('kategori') == 'popcorn' ? 'selected' : '' }}>Popcorn</option>
							<option value="bakery" {{ old('kategori') == 'bakery' ? 'selected' : '' }}>Bakery</option>
							<option value="drink" {{ old('kategori') == 'drink' ? 'selected' : '' }}>Drink</option>
						</select>
						@error('kategori')
							<div class="alert alert-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<div class="mb-3">
						<label class="form-label fw-bold">Harga</label>
						<input type="number" step="0.01" class="form-control @error('harga') is-invalid @enderror" name="harga" value="{{ old('harga') }}" placeholder="Masukkan Harga">
						@error('harga')
							<div class="alert alert-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<div class="mb-3">
						<label class="form-label fw-bold">Stok</label>
						<input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', 0) }}" placeholder="Masukkan Stok">
						@error('stok')
							<div class="alert alert-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<button type="submit" class="btn btn-md btn-primary">SIMPAN</button>
					<button type="reset" class="btn btn-md btn-warning">RESET</button>
					<a href="{{ route('admin-foods.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
				</form>
			</div>
		</div>
	</main>
@endsection