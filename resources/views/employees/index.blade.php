@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/employee.css') }}">

<div class="emp-wrapper">

    <!-- Header -->
    <div class="emp-header">
        <div>
            <h2>Employee <span>Management</span></h2>
            <p>Manage your team members efficiently</p>
        </div>

        <div class="emp-actions">
            <input type="text" placeholder="Search employee..." class="search-input">
            <button onclick="openModal()" class="gradient-btn">+ Add Employee</button>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="emp-stats">
        <div class="stat-card">
            <h4>Total</h4>
            <h1>{{ $employees->count() }}</h1>
        </div>

        <div class="stat-card active">
            <h4>Active</h4>
            <h1>{{ $employees->where('status','active')->count() }}</h1>
        </div>

        <div class="stat-card leave">
            <h4>On Leave</h4>
            <h1>{{ $employees->where('status','on_leave')->count() }}</h1>
        </div>

        <div class="stat-card resigned">
            <h4>Resigned</h4>
            <h1>{{ $employees->where('status','resigned')->count() }}</h1>
        </div>
    </div>

    <!-- Employee Grid -->
    <div class="emp-grid">
        @foreach($employees as $emp)
        <div class="emp-card">

            <div class="badge {{ $emp->status }}">
                {{ strtoupper(str_replace('_',' ',$emp->status)) }}
            </div>

            <img src="{{ $emp->avatar ? asset('storage/'.$emp->avatar) : asset('default-avatar.png') }}" class="emp-avatar">

            <h3>{{ $emp->name }}</h3>
            <p class="emp-role">{{ $emp->role }}</p>

            <div class="emp-buttons">
                <button onclick="openViewModal('{{ $emp->name }}','{{ $emp->role }}','{{ $emp->email }}','{{ $emp->phone }}','{{ $emp->status }}')" class="btn-view">View</button>

                <button onclick="openEditModal({{ $emp->id }},'{{ $emp->name }}','{{ $emp->role }}','{{ $emp->email }}','{{ $emp->phone }}','{{ $emp->status }}')" class="btn-edit">Edit</button>

                <form method="POST" action="{{ route('employees.destroy',$emp->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete">Delete</button>
                </form>
            </div>

        </div>
        @endforeach
    </div>

</div>


<!-- Add Modal -->
<div id="addModal" class="modal">
    <div class="modal-box">
        <h3>Add Employee</h3>

        <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="file" name="avatar">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="role" placeholder="Role" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>

            <select name="status">
                <option value="active">Active</option>
                <option value="on_leave">On Leave</option>
                <option value="resigned">Resigned</option>
            </select>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()">Cancel</button>
                <button type="submit" class="gradient-btn">Create</button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal(){
    document.getElementById('addModal').style.display='flex';
}
function closeModal(){
    document.getElementById('addModal').style.display='none';
}
</script>

@endsection