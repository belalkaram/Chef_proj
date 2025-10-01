@extends('layouts.app')

@section('content')
  <h1 class="text-2xl font-bold mb-6">Your Favorites</h1>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($favorites as $fav)
      @include('partials.recipe-card', ['recipe'=>$fav->recipe])
    @empty
      <p class="text-gray-500">No favorites yet.</p>
    @endforelse
  </div>
@endsection
