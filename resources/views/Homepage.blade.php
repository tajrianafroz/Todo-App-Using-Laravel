@extends('layouts.FrontendLayout')

@section('title', 'Add Todo')

@section('content')
    <div class="col-lg-5 mx-auto">
        <div class="card mt-5 shadow">
            <div class="card-header py-3">
                Add Todo
            </div>
            <div class="card-body p-4">
                <form action="{{route('store')}}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="text" placeholder="Title" class="form-control" name="title">
                        @error('title')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="form-group my-3">
                        <textarea name="detail" class="form-control" placeholder="Description"></textarea>
                        @error('detail')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="pb-1">Deadline</label>
                        <input type="date" class="form-control" name="deadline">
                        @error('deadline')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-secondary my-4">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
