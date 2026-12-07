@extends('layouts.admin')

@section('title', 'Edit Open Recruitment')
@section('page-header', 'Edit Kesempatan Bergabung')
@section('page-subheader', 'Perbarui informasi kesempatan berkontribusi di KMID')

@section('topbar-actions')
    <a href="{{ route('recruitment-openings.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
        Lihat Open Recruitment
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.recruitment-openings.update', $opening) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('recruitment-openings._form')
    </form>
@endsection
