<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px; border-radius: 15px;">
            <h3 class="text-center mb-4">📝 Student Registration</h3>

            <!-- ✅ AJAX form -->
            <form id="studentRegisterForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">👤 Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">📧 Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">🔑 Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">🔑 Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">🚀 Register</button>
            </form>

            <!-- ✅ Success/Error messages -->
            <div id="registerMessage" class="mt-3"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#studentRegisterForm').on('submit', function(e){
            e.preventDefault();

            $.ajax({
                url: "{{ route('student.register') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response){
                    if(response.success){
                        $('#registerMessage').html(
                            `<div class="alert alert-success">${response.message}</div>`
                        );
                        $('#studentRegisterForm')[0].reset();
 
                },
                error: function(xhr){
                    let errors = xhr.responseJSON.errors;
                    let errorHtml = '<div class="alert alert-danger"><ul>';
                    $.each(errors, function(key, value){
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                    errorHtml += '</ul></div>';
                    $('#registerMessage').html(errorHtml);
                }
            });
        });
    });
    </script>
</body>
</html>
