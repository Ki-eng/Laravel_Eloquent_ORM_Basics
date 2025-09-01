@extends('layout')

@section('title')

All Users Data
    
@endsection

@section('content')

<a href="{{ route('user.create') }}" class="btn btn-success btn-sm mb 3">Add New</a>
     {{-- table.table.table-striped.table-bordered --}}
    <table class="table table-striped table-bordered">
     <tr><th>ID</th><th>NAME</th><th>EMAIL</th><th>CITY</th>
         <th>AGE</th><th>View</th><th>Delete</th><th>Update</th></tr>
             @foreach ($users as $user)                    
            <tr>
                <td>{{$user->id}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td>{{$user->city}}</td>
                <td>{{$user->age}}</td>
                <td><a href="{{ route('user.show', $user->id) }}" class="btn btn-primary btn-sm">View</a></td>
                <td>
                    <form action="{{route('user.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
               </td>
                <td><a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Update</a></td>
                            
                        </tr>
                    @endforeach
                </table>
            <div class="mt-4">
         {{-- here we define users not user, as we are printing it outside of foreach loop --}}
                    {{ $users->links() }}
                </div>
    
@endsection
