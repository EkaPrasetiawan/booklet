<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- my style -->
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="asset/style.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">

    <title>Booklet Manajemen</title>
  </head>
  <body class="bg-primary">
    <div class="container-fluid">
        <div class="row min-vh-100 d-flex justify-content-center align-items-center">
            <div class="col-md-3">
                <div class="card">
                    <img src="asset/logo1.png">
                    <h3 class="text-center fw-bold">Login System Booklet</h3>
                    <div class="card-body" style="margin-top: 15px">
                        <div id="loginAlert" class="text-danger text-center mb-2"></div>
                        <form id="loginForm" method="POST">
                            <div>
                              <input type="hidden" name="login" value="1" />
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" autocomplete="off" autofocus Required/></br>
                            </div>
                            <div>
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" autocomplete="off" Required/></br>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <script src="asset/javs.js"></script>
    <script>
      feather.replace();
    </script>
  </body>
</html>