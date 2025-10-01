<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px; border-radius: 15px;">
            <h3 class="text-center mb-4">🔐 Student Login</h3>

            <!-- ✅ AJAX Messages -->
            <div id="loginMessage"></div>

            <!-- ✅ AJAX Login Form -->
            <form id="studentLoginForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">📧 Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">🔑 Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn btn-success w-100">➡️ Login</button>
            </form>

            <div class="text-center mt-3">
                Don’t have an account? <a href="{{ route('student.register') }}">Register here</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#studentLoginForm').on('submit', function(e){
            e.preventDefault();

            $.ajax({
                url: "{{ route('student.login') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response){
                    if(response.success){
                        $('#loginMessage').html(
                            `<div class="alert alert-success">${response.message}</div>`
                        );
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1500);
                    }
                },
                error: function(xhr){
                    let errorMsg = "Invalid credentials, please try again.";
                    if(xhr.responseJSON && xhr.responseJSON.message){
                        errorMsg = xhr.responseJSON.message;
                    }
                    $('#loginMessage').html(
                        `<div class="alert alert-danger">${errorMsg}</div>`
                    );
                }
            });
        });
    });
    </script>
</body>
</html>
