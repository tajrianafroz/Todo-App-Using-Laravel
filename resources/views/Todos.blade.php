@extends('layouts.FrontendLayout')

@section('title', 'All Todos')

@section('content')

<div class="row">
    @foreach($tasks as $task)
    <div class="col-lg-4 my-4">
        <div class="card alltodos shadow">
            <div class="card-header">{{$task->title}} - {{$task->created_at->diffForHumans()}} - <span class="badge bg-{{$task->status ? 'success' : 'warning'}}-subtle text-{{$task->status ? 'success' : 'warning'}}">{{$task->status ? 'Completed' : 'Pending'}}</span></div>
            <div class="card-body">
                <h5>{{$task->detail}}</h5>
                <b>{{$task->deadline}}</b>
            </div>
            <div class="card-footer text-center">
                <a href="{{route('complete', $task->id)}}" class="btn btn-sm btn-success">Complete</a>
                <a href="{{route('edit', $task->id)}}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{route('delete', $task->id)}}" class="btn btn-sm btn-danger">Delete</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
    
@endsection
