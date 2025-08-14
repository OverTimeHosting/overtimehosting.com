@extends('layouts.main')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6">Our Team</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($teamMembers as $member)
                <div class="text-center bg-white rounded-lg shadow-lg p-6">
                    @if($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-32 h-32 mx-auto rounded-full mb-4">
                    @endif
                    <h2 class="text-xl font-bold">{{ $member->name }}</h2>
                    <p class="text-gray-500">{{ $member->role }}</p>
                    <p class="mt-4">{{ $member->bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
