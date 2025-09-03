<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dorano</title>
    <link rel="stylesheet" href="assets/css/style.css<?= "?v=" . rand(99, 99999999) ?>" />
    <script src="assets/fonts/all.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 10px;
            direction: rtl;
            background-color: #efefef;
            box-sizing: border-box;
        }
    </style>
</head>
<?php
if (isset($_GET["del_U"])) {
    $deleteUser = deleteUser_inAdmin($_GET["del_U"]);
    if ($deleteUser) {
        header("location:" . $_SERVER['PHP_SELF'] . "?success=ok");
        exit;
    } else {
        header("location:" . $_SERVER['PHP_SELF'] . "?error=no");
        exit;
    }
}


if (isset($_GET['success'])) {
    // echo '<p class="alert alert-success"">دسته بندی مورد نظر با موفقیت حذف شد.</p>';
    // echo "<script>alert('کاربر با موفقیت حذف شد');</script>";
?>
    <div class="modal-message" style="display: block !important;">
        <div class="modal-message-box" style="transform: translateY(50px);">
            <div><p class="success">کاربر با موفقیت حذف شد</p></div>
            <div><a class="btn-success-message" href="<?=  $_SERVER['PHP_SELF'] ?>"> تایید</a></div>
        </div>
    </div>
<?php
}
if (isset($_GET['error'])) {
    // echo '<p class="alert alert-error"">مشکل در حذف دسته بندی.</p>';
    // echo "<script>alert('مشکل در حذف کاربر');</script>";
    ?>
    <div class="modal-message" style="display: block !important;">
        <div class="modal-message-box" style="transform: translateY(50px);">
            <div><p class="error">مشکل در حذف کاربر</p></div>
            <div><a class="btn-success-message" href="<?=  $_SERVER['PHP_SELF'] ?>"> تایید</a></div>
        </div>
    </div>
<?php
}


?>

<body>
    <div class="container">
        <h1>پنل مدیریت <span class="color-blue">Dorano</span></h1>
        <header class="header-top">
            <div>
                <ul>

                    <li><a href="<?= BASE_URL ?>" target="_blank" class="stutustoggle"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= BASE_URL ?>adm.php" class="stutustoggle back-blue">همه </a></li>
                    <li class="list-header-admin"><a href="?verified=1" class="stutustoggle backcolor-green">فعال </a><sup class="number-count activeNumber"></sup></li>
                    <li class="list-header-admin"><a href="?verified=0" class="stutustoggle">غیر فعال </a></li><sup class="number-count notActiveNumber"></sup>

                </ul>
            </div>
            <div>
                <ul>
                    <li>
                        <!-- <form action="" class="clear" method="post">
                            <div class="searchform"> -->
                        <input type="text" name="search" class="textbox" id="search" placeholder="جستجو کنید ..." required>
                        <!-- <input type="submit" name="searchbtn" value="جستجو"> -->
                        <!-- <button type="submit"><i class="fas fa-search"></i></button> -->
                        <!-- </div>
                        </form> -->

                        <div class="search-result" style="display: none;">
                    </li>
                    <li><a href="#" class="stutustoggle openModal-adminInfo">ویرایش اطلاعات ادمین</a></li>
                    <li><a href="?logout=1" class="stutustoggle">خروج</a></li>
                </ul>
            </div>
        </header>
        <div class="table">
            <table id="list">
                <tr class="header-panelAdm">
                    <th style="">ردیف</th>
                    <th style=""> نام و نام خانوادگی</th>
                    <th style="">شناسه دستگاه</th>
                    <th style="">پلاک خودرو</th>
                    <th style="">شماره تلفن</th>
                    <th style="">رمز عبور</th>
                    <!-- <th style="">زمان باقی مانده</th> -->
                    <th style="">وضعیت</th>
                    <th style="">صفحه کاربر</th>
                    <th style="">حذف کاربر</th>
                </tr>
                <?php


                foreach ($userInfo as $index => $value) { ?>

                    <tr class="list-user">
                        <td><?= $index + 1 ?></td>
                        <td><?= $value->name_family ?></td>
                        <td><?= $value->id_user ?></td>
                        <td><?= $value->carPlate ?></td>
                        <td><?= $value->phoneNumber ?></td>
                        <td><?php
                            $pass = $value->pass;
                            $unhash_pass = encrypt_decrypt($pass, 'decrypt');
                            echo $unhash_pass;


                            ?></td>
                        <!-- <td> -->
                        <?php
                        $verify = $value->verified;
                        $data = $value->payment_day;
                        // $day;
                        // $month;
                        // if ($data >= 0) {
                        //     $month = floor($data / 30);
                        //     $day = $data % 30;
                        //     if ($data == 0) {
                        //         $day = 0;
                        //     }
                        //     if ($month == 0) {
                        //         echo ($day . ' روز ');
                        //     } elseif ($day == 0) {
                        //         echo ($month . ' ماه ');
                        //     } else {
                        //         echo ($month . ' ماه ' . ' , ' . $day . ' روز ');
                        //     }
                        // }
                        ?>
                        <!-- </td> -->
                        <td>
                            <ul>
                                <li><button class="toggle stutustoggle <?= $verify ? 'active' : 'notActive' ?>" data-user='<?= $value->id ?>'>
                                        <?php

                                        if ($verify) {
                                            echo "فعال";
                                        } else {
                                            echo "غیرفعال";
                                        }
                                        ?>
                                    </button></li>
                            </ul>
                        </td>

                        <td class="review-user"><a href="<?= BASE_URL . '?map=' . encrypt_decrypt($value->phoneNumber, 'encrypt');  ?>" target="_blonk"><img src="<?= BASE_URL ?>assets/css/images/send-url.png" alt=""></a></td>
                        <td class="delete_user"><a href="<?= $_SERVER['PHP_SELF'] ?>?del_U=<?= $value->id ?> "><i class="fa fa-trash-alt"></i></a></td>
                    </tr>
                <?php } ?>

            </table>
        </div>
        <!-- <div class="pagination">
            <a href="#">&raquo;</a>

            <?php
            // for ($i = 1; $i <= $count; $i++) {
            //     var_dump($_GET['page']);

            //     if ($i == $_GET['page']) {
            //         echo '<a href="'.$_SERVER['PHP_SELF'].'?page='. $i .'" class="paginate active-page">' . $i . '</a>';
            //     }
            //      else {
            //         echo '<a href="'.$_SERVER['PHP_SELF'].'?page='. $i .'" class="paginate">' . $i . '</a>';
            //     }
            // }
            ?>

            <a href="#"> &laquo;</a>
        </div> -->
    </div>
    <div class="admin-modal">
        <div class="modal-userPanel" style="display: none;">
            <div class="modal-box-userPanel">
                <div class="modal-title">
                    <span class="close">X</span>
                    <h4 class="">نام وبسایت</h4>
                </div>
                <form action="" id="update-adminInfo">
                    <div>
                        <label for="uuerName-admin">نام کاربری : </label>
                        <input type="text" class="" name="admin-name" placeholder="نام کاربری را وارد کنید ...">
                    </div>
                    <div>
                        <label for="uuerName-admin">رمز عبور : </label>
                        <input type="text" name="admin-password" placeholder=" رمز عبور را وارد کنید ...">
                    </div>
                    <div>
                        <input type="submit" id="btn-update-adminInfo" value="ویرایش">
                        <div class="ajax_result_adminInfo"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script> -->
    <script src="assets/js/jquery-3.4.1.min.js"></script>
    <!-- <script src="assets/js/main.js"></script> -->
    <script>
        $(document).ready(function() {


            $(".close").click(function() {
                $(".modal-userPanel").fadeOut(200);
            });
            $('.openModal-adminInfo').click(function(e) {
                e.preventDefault();
                $('.modal-userPanel').fadeIn(200);
            });


            $('#search').keyup(function() {
                let query = $(this).val().toLowerCase();

                $('#list .list-user').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(query) > -1);
                });

            });
            // var enable_disable=$('.stutustoggle').text('غیرفعال').length;
            // console.log(enable_disable);
            var enabled_NmberCount = $('#list .list-user button.active').length;
            if (enabled_NmberCount == '0') {
                $('.activeNumber').html('0');
            } else {
                $('.activeNumber').html(enabled_NmberCount);
            }



            var disable_NmberCount = $('#list .list-user button.notActive').length;
            if (disable_NmberCount == '0') {
                $('.notActiveNumber').html('0');
            } else {
                $('.notActiveNumber').html(disable_NmberCount);
            }
            // if(){
            //     console.log($('#list .list-user button').length);
            // }
            // var enable_disable = $('.stutustoggle').text();
            // if(enable_disable == "فعال"){
            //     console.log(enable_disable.length);

            // }

            // $('#search').keyup(function() {
            //     const input = $(this);
            //     const searchResult = $('.search-result');
            //     searchResult.html("... در حال جستجو");
            //     $.ajax({
            //         url: '<?= BASE_URL . 'process/search-adm.php' ?>',
            //         method: 'POST',
            //         data: {
            //             keyword: input.val()
            //         },
            //         success: function(response) {
            //             searchResult.slideDown().html(response);
            //         }
            //     });
            // })
            // let btn_status = $('.toggle');
            // // console.log(btn_status.length);
            // // for (let i; i < btn_status.length; i++) {
            // if (btn_status.hasClass('active')) {
            //     btn_status.text('فعال');
            //     console.log('ok');
            // } else {
            //     for (let i; i < btn_status.length; i++) {
            //         if (btn_status.hasClass('active') == '') {
            //             console.log('no');
            //             btn_status.text('غیر فعال');
            //         }
            //     }
            // }
            // else if (btn_status.hasClass('active') == '') {
            //     console.log('no');
            //     btn_status.text('غیر فعال');
            // }
            //     btn_status.hasClass('active').text('ydv tuhg');
            // }

            $('.toggle').click(function() {

                const btn = $(this);
                const userid = btn.attr('data-user');
                const userverify = btn.hasClass('active') ? 1 : 0;
                $.ajax({
                    url: '<?= BASE_URL . 'process/statusToggle.php' ?>',
                    method: 'POST',
                    data: {
                        id: userid,
                        is_activate:userverify
                    },
                    success: function(response) {
                        // console.log(response);
                        if (response == 1) {
                            btn.toggleClass('active');
                            // btn.addClass('active');
                            // btn.text('فعال');


                            if (btn.hasClass('active')) {
                                btn.text('فعال');
                                // btn.addClass('active');
                            }
                            if (btn.hasClass('active') == '') {
                                btn.text('غیرفعال');
                                // btn.addClass('notActive');
                            }


                        }
                        // else{
                        //     btn.removeClass('active');
                        //     btn.text('غیر فعال');
                        // }
                    }
                });
            });

            $('#btn-update-adminInfo').click(function(e) {

                e.preventDefault();
                var form = $('#update-adminInfo');
                var Result_update_adminInfo = $('.ajax_result_adminInfo');
                var formInfo = form.serialize();
                $.ajax({
                    url: '<?= BASE_URL . 'process/edit-adminInfo.php' ?>',
                    data: form.serialize(),
                    type: 'post',
                    success: function(response) {
                        Result_update_adminInfo.html(response);
                        var resultajax = $('.ajax_result_adminInfo p');

                        if (resultajax.hasClass('success')) {
                            setTimeout(function() {
                                location.reload()
                            }, 1000);
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            });

        });
    </script>
</body>

</html>
