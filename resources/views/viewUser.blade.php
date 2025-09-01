@extends('layout')

@section('title')

User Detail
    
@endsection

@section('content')

 {{-- table.table.table-striped.table-bordered --}}
 <table class="table table-striped table-bordered">
    <tr>
        <th width = "80px">Id :  </th>
        <td>{{ $users->id }}</td>
    </tr>
    <tr>
        <th width = "80px">Name : </th>
        <td>{{ $users->name }}</td>
    </tr>
    <tr>
        <th width = "80px">Email : </th>
        <td>{{ $users->email }}</td>
    </tr>
    <tr>
        <th width = "80px">City : </th>
        <td>{{ $users->city }}</td>
    </tr>
    <tr>
        <th width = "80px">Age : </th>
        <td>{{ $users->age }}</td>
    </tr>
                    
 </table>
 <a href="{{route('user.index')}}" class="btn btn-danger">Back</a>
    
@endsection