@extends('layouts.app')
@section('title', 'ប្រវត្ដិរូប')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0" style="max-width: 800px; margin: 0 auto;">

        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">គ្រប់គ្រងប្រវត្តិរូបផ្ទាល់ខ្លួន</h5>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('profiles.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">ឈ្មោះគណនី <span class="text-danger">*</span></label>
                        <input type="text"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">អាសយដ្ឋាន Email <span class="text-danger">*</span></label>
                        <input type="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">ពាក្យសម្ងាត់ថ្មី (Password)</label>
                        <input type="password"
                            name="password"
                            class="form-control"
                            placeholder="ទុកទទេរ បើមិនចង់ផ្លាស់ប្តូរ">
                        <small class="text-muted" style="font-size: 11px;">យ៉ាងហោចណាស់ ៦ ខ្ទង់</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-muted">តួនាទីក្នុងប្រព័ន្ធ (Role)</label>
                        <input type="text"
                            value="{{ auth()->user()->role->name ?? 'អ្នកប្រើប្រាស់ទូទៅ' }}"
                            class="form-control bg-light"
                            readonly>
                    </div>
                </div>

                <hr class="text-muted my-3">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        រក្សាទុកការកែប្រែ
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection