@extends('layout')

@section('title')

Update User Data
    
@endsection

@section('content')

 <form action="{{ route('user.update', $users->id) }}"   method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="username" class="form-label">User Name</label>
        <input type="text" value="{{ old('username', $users->name) }}" class="form-control 
        @error('username') is-invalid @enderror" name="username">
        <span class="text-danger">
            @error('username')
                {{ $message }}
            @enderror
        </span>
    </div>    
    <div class="mb-3">
        <label for="useremail" class="form-label">User Email</label>
        <input type="email" value="{{ old('useremail', $users->email) }}" class="form-control 
        @error('useremail') is-invalid @enderror" name="useremail">
        <span class="text-danger">
            @error('useremail')
                {{ $message }}
            @enderror
        </span>
    </div>    
    <div class="mb-3">
        <label for="usercity" class="form-label">User City</label>
        <input type="text" value="{{ old('usercity', $users->city) }}" class="form-control 
        @error('usercity') is-invalid @enderror" name="usercity">
        <span class="text-danger">
            @error('usercity')
                {{ $message }}
            @enderror
        </span>
    </div>    
    <div class="mb-3">
        <label for="userage" class="form-label">User Age</label>
        <input type="number" value="{{ old('userage', $users->age) }}" class="form-control 
        @error('userage') is-invalid @enderror" name="userage">
        <span class="text-danger">
            @error('userage')
                {{ $message }}
            @enderror
        </span>
    </div>  
    <div class="mb-3">
        <input type="submit" value="Save" class="btn btn-success">
    </div>
 </form>                    
 </table>
    
@endsection