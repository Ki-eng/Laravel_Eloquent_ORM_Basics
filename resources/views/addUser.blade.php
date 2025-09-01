@extends('layout')

@section('title')

Add New User
    
@endsection

@section('content')

 <form action="{{ route('user.store') }}" , method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="username" class="form-label">User Name</label>
        <input type="text" class="form-control @error('username') 
        is-invalid @enderror" name="username" >
        <span>
            @error('username')
                {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-3">
        <label for="useremail" class="form-label">User Email</label>
        <input type="email" class="form-control @error('useremail') 
        is-invalid" @enderror name="useremail" >
        <span>
            @error('useremail')
                {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-3">
        <label for="usercity" class="form-label">User City</label>
        <input type="text" class="form-control @error('usercity') 
        is-invalid @enderror" name="usercity" >
        <span>
            @error('usercity')
                {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-3">
        <label for="userage" class="form-label">User Age</label>
        <input type="number" class="form-control @error('userage') 
        is-invalid @enderror" name="userage" >
        <span>
            @error('userage')
                {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-3">
        <input type="submit" value="save" class="btn btn-success">
    </div>
 </form>                    
 </table>    
@endsection