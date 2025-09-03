<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= SITE_TITLE ?></title>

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

        <div class="modal1">

            <div class="modal-box">

                <h3 class="modal-title"> ثبت نام در سایت </h3>

                <form action="<?= site_url('process/registerUser.php') ?>" method="post" id="formRegister">

                    <section>
                        <div>

                            <label for="">نام و نام خانوادگی  : </label>

                            <input type="text" name="name_family" placeholder="نام و نام خانوادگی خود را وارد کنید ...">

                        </div>

                        <div>

                            <label for="">شناسه دستگاه : </label>

                            <input type="text" name="id_user" value="<?php if (isset($_POST['id_user'])) echo $_POST['id_user'] ?>" class="user_id" placeholder="شماره سیمکارت داخل دستگاه را وارد کنید ...">

                        </div>


                    </section>

                    <section>

                        <div>

                            <label for="">نوع خودرو : </label>

                            <input type="text" name="carType" placeholder="نوع خودرو را وارد کنید ... مثال:پژو">

                        </div>

                        <div>

                            <label for="">پلاک خودرو : </label>

                            <input type="text" name="carPlate" placeholder=" مثال : 55 غ 366 ایران 20">

                        </div>

                    </section>

                    <section>
                        <div>

                            <label for="">شماره همراه : </label>

                            <input type="text" name="phoneNumber" placeholder="شماره همراه خود را وارد کنید ...">

                        </div>

                        <div>

                            <label for="">رمز ورود : </label>

                            <input type="password" name="pass" placeholder="رمز خود را وارد کنید ...">

                        </div>


                    </section>

                    <input type="submit" id="insertbtn" name="insertbtn" value="ثبت نام ">





                </form>


                <?php


                if (isset($_GET["error"])) {

                    echo '<p class="error">شماره تلفن صحیح وارد نشده است.</p>';
                }
                if (isset($_GET["errorPass"])) {

                    echo '<p class="error">رمز ورود معتبر نمیباشد .</p>';
                }
                if (isset($_GET["errorid"])) {

                    echo '<p class="error">شناسه دستگاه به درستی وارد نشده است .</p>';
                }
                if (isset($_GET["errorid_user"])) {

                    echo '<p class="error">شناسه دستگاه قبلا استفاده شده است .</p>';
                }
                if (isset($_GET["error_phoneNumber"])) {

                    echo '<p class="error">شماره موبایل قبلا استفاده شده است .</p>';
                }

                if (isset($_GET["empty"])) {

                    echo '<p class="error">تمام فیلد ها را پر کنید!</p>';
                }

                if (isset($_GET["wrong"])) {

                    echo '<p class="error">مشکلی در ثبت مکان بوجود آمده است.</p>';
                }
                if (isset($_GET["statusError"])) {

                    echo '<p class="error errorStatus">اشتراک خود را پرداخت کنید. <a href="tpl/tpl-payment.php" class="link-payment">لینک پرداخت</a></p>';
                }


                ?>


                <a href="tpl/tpl-login.php" class="login"> وارد شوید <i class="far fa-arrow-alt-circle-left"></i></a>

            </div>



        </div>

    </div>





    <!-- <script src="assets/js/jquery-3.4.1.min.js"></script> -->

    <script>

    </script>

</body>



</html>