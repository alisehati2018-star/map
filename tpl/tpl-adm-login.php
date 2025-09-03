
<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LoginAdmin</title>

    <link rel="stylesheet" href="assets/css/style.css<?= "?v=" . rand(99, 99999999) ?>" />
    <script src="assets/fonts/all.min.js"></script>

    <style>

        html,

        body {

          background: url("assets/css/images/Earth_cover.jpg") no-repeat fixed;
          background-size: 118% 100%;
          /* background-size: cover; */
          background-position: right top;

        }


    </style>

</head>



<body>

    <div class="main">

        <div class="modal2">

            <div class="modal-box">

                <h3 class="modal-title"> ورود ادمین </h3>

                <form action="process/loginAdm.php" method="post" id="formLogin">

                    <section>

                        <div>

                            <label for="">نام کاربری : </label>

                            <input type="text" class="number" name="username" placeholder=" نام کاربری خود را وارد کنید ...">

                        </div>

                    </section>

                    <section>

                        <div>

                            <label for="">رمز ورود : </label>

                            <input type="password" name="password" placeholder="رمز خود را وارد کنید ...">

                        </div>

                    </section>

                    <input type="submit" id="loginbtn" name="loginbtnAdm" value="ورود">


                    <div class="login-result"></div>

                </form>

                <?php

                if (isset($_GET["error"])) {

                    echo '<p class="error">نام کاربری یا رمز ورود اشتباه است.</p>';

                }

                if (isset($_GET["empty"])) {

                    echo '<p class="error"> فیلد ها را پر کنید!</p>';

                }

                // if (isset($_GET["wrong"])) {

                //     echo '<p class="error">مشکلی در ثبت مکان بوجود آمده است.</p>';

                // }

                ?>

            <!-- <a href="../" class="register">ثبت نام کنید <i class="far fa-arrow-alt-circle-left"></i></a> -->

            </div>



        </div>

    </div>

</body>



</html>
