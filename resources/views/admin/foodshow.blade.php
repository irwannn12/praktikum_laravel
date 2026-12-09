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
						<li class="breadcrumb-item active" aria-current="page">Detail Menu Food</li>
					</ol>
				</nav>
			</div>
		</div>
		<!--end breadcrumb-->
		<h6 class="mb-0 text-uppercase">Detail Menu Food</h6>
		<hr/>
		<div class="row">
			<div class="col-md-4">
				<div class="card border-0 shadow-sm rounded">
					<div class="card-body text-center">
						<img src="{{ asset('/storage/foodgambar/'.$food->gambar) }}" class="rounded img-fluid">
					</div>
				</div>
			</div>
			<div class="col-md-8">
				<div class="card border-0 shadow-sm rounded">
					<div class="card-body">
						<h3>{{ strtoupper($food->nama) }}</h3>
						<hr/>
						<p><strong>Kategori:</strong> {{ strtoupper($food->kategori) }}</p>
						<p><strong>Harga:</strong> Rp {{ number_format($food->harga, 0, ',', '.') }}</p>
						<p><strong>Stok:</strong> {{ $food->stok }}</p>
						<hr/>
						<a href="{{ route('admin-foods.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection