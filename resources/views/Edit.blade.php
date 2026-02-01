@extends('layouts.FrontendLayout')

@section('title', 'Edit Todo')

@section('content')
    <div class="col-lg-5 mx-auto">
        <div class="card mt-5 shadow">
            <div class="card-header py-3">
                Edit Todo
            </div>
            <div class="card-body p-4">
                <form action="{{route('update', $task->id)}}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input value="{{$task->title}}" type="text" placeholder="Title" class="form-control" name="title">
                        @error('title')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="form-group my-3">
                        <textarea name="detail" class="form-control" placeholder="Description">{{$task->detail}}</textarea>
                        @error('detail')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="pb-1">Deadline</label>
                        <input value="{{$task->deadline}}" type="date" class="form-control" name="deadline">
                        @error('deadline')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-secondary my-4">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
