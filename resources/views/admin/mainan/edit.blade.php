@extends('admin.layouts.app')

@section('title', 'Edit Mainan')

@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-3xl font-black">Edit Mainan #{{ $mainan->id_mainan }}</h1>
    <form method="POST" action="{{ route('admin.mainan.update', $mainan) }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-line bg-panel p-6">
        @csrf
        @method('PUT')
        @include('admin.mainan._form')
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.mainan.index') }}" class="rounded-full border border-line px-5 py-2.5 text-sm font-semibold hover:border-white">Batal</a>
            <button type="submit" class="rounded-full bg-lego px-6 py-2.5 text-sm font-bold text-black hover:brightness-110">Perbarui</button>
        </div>
    </form>
</div>
@endsection
