@extends('central.layout')

@section('content')
  <h2 class="text-xl font-semibold mb-4">User (Central)</h2>
  @if(session('success')) <div class="p-3 mb-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div> @endif
  <p class="text-gray-600">Silakan lengkapi CRUD sesuai kebutuhan. (Index ini placeholder)</p>
@endsection
