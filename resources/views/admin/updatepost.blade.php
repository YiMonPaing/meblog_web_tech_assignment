<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::check() && Auth::user()->usertype=='admin')
            {{ __('Admin Dashboard') }}
            @else
            {{ __('User Dashboard') }}
            @endif
        </h2>
    </x-slot>
@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" style="text-align: center; border: 1px solid greenyellow">
                    @if (session(('status')))
                    <div style="background-color:aliceblue;" class="alert alert_success">
                        {{ session('status') }}
                    </div>                    
                    @endif
                    <form action="{{ route('admin.postupdate') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                        <input type="text" name="title" value="{{ $post->title }}"><br><br><br>
                        <textarea style="width: 400px; height: 400px;" name="description", id="">
                            {{$post->description}}
                        </textarea><br><br><br>
                        <label>Old Image</label>
                        <img src="{{ assert('img/'.$post->image) }}" style="width: 100px; height: 100px" 
                        alt="{{ $post->image }}">
                        <lable>Uplode new Image</lable>
                        <input type="file" name="image"><br><br><br>
                        <input style="border: 1px solid green; text-align: center; padding: 10px"  
                        type="submit" name="submit" value="update post">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
</x-app-layout>