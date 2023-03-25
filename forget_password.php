<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="https://sdovalenzuelacity.deped.gov.ph/wp-content/uploads/2021/04/New-DO-Logo.png" type="image/x-icon">

    <style>
      html{
        font-size: 17px;
      }
    </style>
  </head>

  <body style="background: url(https://cdn.pixabay.com/photo/2017/07/01/19/48/background-2462431_960_720.jpg) no-repeat; background-size: cover; background-color: #e5e5e5; background-blend-mode: overlay; ">
    <div class="container d-flex flex-column">
      <div class="row align-items-center justify-content-center
          min-vh-100">
        <div class="col-12 col-md-8 col-lg-4">
          <div class="card shadow-lg">
            <div class="card-body">
              <div class="mb-4">
                <h5>Forgot Password?</h5>
                <p class="mb-2">Enter your registered email to reset the password
                </p>
              </div>

              <form action='sendEmail.php' method='post'>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" id="email" class="form-control" name="email" placeholder="Enter Your Email" required>
                  <input type="hidden" name='newPass' id='randomPass'>
                </div>
                <div class="mb-3 d-grid">
                  <button type="submit" class="btn btn-primary" name='send'>Reset Password</button>
                </div>
                <span>Don't have an account? <a href="index.php">sign in</a></span>
              </form>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>

      const pass = document.querySelector("#randomPass")

      function generateRandomPassword() {
        const charset = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        let password = "";
        for (let i = 0; i < 10; i++) {
          const randomIndex = Math.floor(Math.random() * charset.length);
          password += charset[randomIndex];
        }
        return password;
      }

      pass.value = generateRandomPassword();


    </script>
  </body>

</html>