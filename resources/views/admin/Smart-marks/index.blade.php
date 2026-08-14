@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h4>Smart Marks Entry</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('smart-marks.store') }}">

            @csrf

            <div class="row mb-4">

                <div class="col-md-4">

                    <label>Assessment</label>

                    <select name="exam_id" class="form-control" required>

                        <option value="">Select Assessment</option>

                        @foreach($exams as $exam)

                        <option value="{{ $exam->id }}">
                            {{ $exam->assessment_name }}
                            -
                            {{ $exam->term }}
                            -
                            {{ $exam->academic_year }}
                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">
    <label>Class</label>

    <select name="class_id" id="class_id" class="form-control" required>
        <option value="">Select Class</option>

        @foreach($classes as $class)
            <option value="{{ $class->id }}">
                {{ $class->class_name }}
            </option>
        @endforeach
    </select>
</div>

                <div class="col-md-4">

                    <label>Subject</label>

                    <select id="subject_id"
                            name="subject_id"
                            class="form-control"
                            required>

                        <option value="">Select Subject</option>

                    </select>

                </div>

            </div>

            <div class="mb-3">

                <button type="button"
                        id="loadStudents"
                        class="btn btn-primary">

                    Load Students

                </button>

            </div>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>#</th>

                        <th>Admission</th>

                        <th>Student Name</th>

                        <th width="150">Marks</th>

                        <th width="200">Remarks</th>

                    </tr>

                </thead>

                <tbody id="studentsTable">

                    <tr>

                        <td colspan="5" class="text-center">

                            Select Class then click Load Students

                        </td>

                    </tr>

                </tbody>

            </table>

            <button class="btn btn-success">

                Save Marks

            </button>

        </form>

    </div>

</div>

</div>

<script>

document.getElementById('class_id').addEventListener('change', function(){

    let classId=this.value;

    fetch('/smart-marks/subjects/'+classId)

    .then(res=>res.json())

    .then(data=>{

        let subject=document.getElementById('subject_id');

        subject.innerHTML='<option value="">Select Subject</option>';

        data.forEach(function(item){

            subject.innerHTML +=
            `<option value="${item.id}">
                ${item.subject_name}
            </option>`;

        });

    });

});

document.getElementById('loadStudents').addEventListener('click',function(){

    let classId=document.getElementById('class_id').value;

    if(classId==""){

        alert("Select Class");

        return;

    }

    fetch('/smart-marks/students/'+classId)

    .then(res=>res.json())

    .then(data=>{

        let rows='';

        let no=1;

        data.forEach(function(student){

            rows+=`

            <tr>

                <td>${no++}</td>

                <td>${student.admission_no}</td>

                <td>${student.first_name} ${student.last_name}</td>

                <td>

                    <input type="number"

                           class="form-control"

                           min="0"

                           max="100"

                           name="marks[${student.id}]">

                </td>

                <td>

                    <input type="text"

                           class="form-control"

                           name="remarks[${student.id}]">

                </td>

            </tr>

            `;

        });

        document.getElementById('studentsTable').innerHTML=rows;

    });

});

</script>

@endsection