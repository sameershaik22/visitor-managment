@extends('dashboard')

@section('content')

<h2 class="mt-3">Visitor Management</h2>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/visitor">Visitor Management</a></li>
        <li class="breadcrumb-item active">Add New Visitor</li>
    </ol>
</nav>
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Add New Visitor</div>
            <div class="card-body">
                <form method="POST" action="{{ route('visitor.store') }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label><b>Visitor Name</b></label>
                        <input type="text" name="visitor_name" class="form-control" />
                        @error('visitor_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label><b>Meet Person Name</b></label>
                        <div class="row">
                            <div class="col col-md-10">
                                <input type="text" name="meet_person_name[]" class="form-control" />
                            </div>
                            <div class="col col-md-2">
                                <button type="button" name="add_meet_person" id="add_meet_person" class="btn btn-success btn-sm">+</button>
                            </div>
                        </div>
                        <div id="append_meet_person"></div>
                        @error('meet_person_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label><b>Department</b></label>
                        <select name="department" class="form-control">
                            <option value="">Select Department</option>
                            <option value="CSE">CSE</option>
                            <option value="ECE">ECE</option>
                        </select>
                        @error('department')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label><b>In Time</b></label>
                        <input type="datetime-local" name="in_time" class="form-control" />
                        @error('in_time')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label><b>Status</b></label>
                        <select name="status" class="form-control">
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <input type="submit" class="btn btn-primary" value="Add Visitor" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    var count_meet_person = 0;

    $(document).on('click', '#add_meet_person', function(){
        count_meet_person++;
        
        var html = `
        <div class="row mt-2" id="meet_person_`+count_meet_person+`">
            <div class="col-md-10">
                <input type="text" name="meet_person_name[]" class="form-control" />
            </div>
            <div class="col-md-2">
                <button type="button" name="remove_meet_person" class="btn btn-danger btn-sm remove_meet_person" data-id="`+count_meet_person+`">-</button>
            </div>
        </div>
        `;

        $('#append_meet_person').append(html);
    });

    $(document).on('click', '.remove_meet_person', function(){
        var button_id = $(this).data('id');
        $('#meet_person_'+button_id).remove();
    });
});
</script>

@endsection