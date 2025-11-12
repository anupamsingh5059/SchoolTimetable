<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Timetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="p-4 bg-light">

<div class="container">
    <h2 class="text-center fw-bold text-primary mb-4">📘 School Timetable Management</h2>

    <!-- Add New Timetable Form -->
    <div class="card shadow p-4 mb-4">
        <div id="errors" style="color:red;"></div>
        <form id="addTimetableForm">
            @csrf
            <div class="row g-2">
                <div class="col-md-2">
                    <input type="text" name="day" class="form-control" placeholder="Day" required>
                </div>
                <div class="col-md-1"><input type="text" name="period_1" class="form-control" placeholder="P1"></div>
                <div class="col-md-1"><input type="text" name="period_2" class="form-control" placeholder="P2"></div>
                <div class="col-md-1"><input type="text" name="period_3" class="form-control" placeholder="P3"></div>
                <div class="col-md-1"><input type="text" name="period_4" class="form-control" placeholder="P4"></div>
                <div class="col-md-1"><input type="text" name="period_5" class="form-control" placeholder="P5"></div>
                <div class="col-md-1"><input type="text" name="period_6" class="form-control" placeholder="P6"></div>
                <div class="col-md-1"><input type="text" name="period_7" class="form-control" placeholder="P7"></div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Timetable Table -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white fw-semibold">📅 Weekly Timetable</div>
        <div class="card-body p-0">
            <table class="table table-bordered text-center align-middle m-0">
                <thead class="table-secondary">
                    <tr>
                        <th>Day</th>
                        <th>10:25-10:05</th><th>10:05-10:45</th><th>11:10-11:50</th><th>11:50-12:30</th>
                        <th>1:10-1:50</th><th>1:50-2:30</th><th>2:35-3:15</th>
                        <th width="130">Actions</th>
                    </tr>
                </thead>
                <tbody id="timetableBody">
                    @foreach($timetables as $t)
                    <tr data-id="{{ $t->id }}">
                        <td>{{ $t->day }}</td>
                        <td>{{ $t->period_1 }}</td>
                        <td>{{ $t->period_2 }}</td>
                        <td>{{ $t->period_3 }}</td>
                        <td>{{ $t->period_4 }}</td>
                        <td>{{ $t->period_5 }}</td>
                        <td>{{ $t->period_6 }}</td>
                        <td>{{ $t->period_7 }}</td>
                        <td>
                            <button class="btn btn-sm btn-info text-white editBtn">Edit</button>
                            <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <!-- <tr><th>Snack Brack<td>10:45-11:10</td></th></tr>
                 <tr class=""><th>Lunch Brack<td>12:30-1:10</td></th></tr> -->

                <tr class="table-warning">
                <th colspan="2">Snack Break</th>
                <td>10:45 - 11:10</td>
                <th colspan="2">Lunch Break</th>
                <td>12:30 - 1:10</td>
                 <th colspan="2"> Break</th>
                <td>2:30 - 2:35</td>~
                </tr>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editTimetableModal" tabindex="-1" aria-labelledby="editTimetableModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="editTimetableModalLabel">Edit Timetable</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editTimetableForm">
            @csrf
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="day" id="edit_day" class="form-control" placeholder="Day" required>
                    </div>
                    <div class="col-md-1"><input type="text" name="period_1" id="edit_period_1" class="form-control" placeholder="P1"></div>
                    <div class="col-md-1"><input type="text" name="period_2" id="edit_period_2" class="form-control" placeholder="P2"></div>
                    <div class="col-md-1"><input type="text" name="period_3" id="edit_period_3" class="form-control" placeholder="P3"></div>
                    <div class="col-md-1"><input type="text" name="period_4" id="edit_period_4" class="form-control" placeholder="P4"></div>
                    <div class="col-md-1"><input type="text" name="period_5" id="edit_period_5" class="form-control" placeholder="P5"></div>
                    <div class="col-md-1"><input type="text" name="period_6" id="edit_period_6" class="form-control" placeholder="P6"></div>
                    <div class="col-md-1"><input type="text" name="period_7" id="edit_period_7" class="form-control" placeholder="P7"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
  </div>
</div>

<script>
$(function() {

    // Add new timetable
    $('#addTimetableForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('timetables.save') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                alert(res.message);
                location.reload();
            },
            // error: function(err) {
            //     alert("Error saving data!");
                
            // }

                    error: function(xhr) {
                    if (xhr.status === 422) { // Validation error
                        let errors = xhr.responseJSON.errors;
                        let errorHtml = '<ul>';
                        $.each(errors, function(key, value) {
                            errorHtml += '<li>' + value[0] + '</li>'; // first error message
                        });
                        errorHtml += '</ul>';
                        $('#errors').html(errorHtml);

                         // Remove errors after 5 seconds
                        setTimeout(function() {
                            $('#errors').fadeOut('slow', function() {
                                $(this).html('').show(); // clear content and reset display
                            });
                        }, 5000); // 5000ms = 5 seconds
                    }
                }
        });
    });

    // Edit timetable (open modal)
    $('.editBtn').click(function() {
        let id = $(this).closest('tr').data('id');

        $.get('/timetables/get/' + id, function(data) {
            // Fill modal fields
            $('#edit_id').val(data.id);
            $('#edit_day').val(data.day);
            $('#edit_period_1').val(data.period_1);
            $('#edit_period_2').val(data.period_2);
            $('#edit_period_3').val(data.period_3);
            $('#edit_period_4').val(data.period_4);
            $('#edit_period_5').val(data.period_5);
            $('#edit_period_6').val(data.period_6);
            $('#edit_period_7').val(data.period_7);

            // Show modal
            $('#editTimetableModal').modal('show');
        });
    });

    // Update timetable (submit inside modal)
    $('#editTimetableForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('timetables.save') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                alert(res.message);
                $('#editTimetableModal').modal('hide');
                location.reload();
            },
            error: function(err) {
                alert("Error updating data!");
            }
        });
    });

    // Delete timetable
    $('.deleteBtn').click(function() {
        if (!confirm('Are you sure you want to delete this record?')) return;
        let id = $(this).closest('tr').data('id');

        $.ajax({
            url: '/timetables/delete/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                alert(res.message);
                location.reload();
            }
        });
    });

});
</script>

</body>
</html>
