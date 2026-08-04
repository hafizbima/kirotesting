@extends('layouts.app')
@section('title', 'Scoreboard')

@section('content')
<livewire:scoreboard :match-id="$match->id" />
@endsection
