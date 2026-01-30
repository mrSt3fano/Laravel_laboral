@extends('livewire.chat-app')

@section('respuesta')

    @if ($answer)
        <div>
            {{ $answer }}
        </div>
    @endif

@endsection
