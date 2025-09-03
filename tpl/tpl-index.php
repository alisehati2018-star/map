<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= SITE_TITLE ?></title>

    <!-- برای جلوگیری از خواندن کش قبلی پس از هر بار رفرش <?= "?v=" . rand(99, 99999999) ?>  -->



    <link rel="stylesheet" href="assets/js/datePicker/js-persian-cal.css<?= "?v=" . rand(99, 99999999) ?>" />
    <link rel="stylesheet" href="assets/js/datePicker/jalalidatepicker.min.css<?= "?v=" . rand(99, 99999999) ?>" />
    <link rel="stylesheet" href="assets/css/style.css<?= "?v=" . rand(99, 99999999) ?>" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A==" crossorigin="" />
    <script src="assets/fonts/all.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.css" />


</head>


<body>

    <div class="main">

        <div class="box-header">

            <div class="head">

                <div class="h-menu">

                    <img src="assets/css/images/menu-bars.png" alt="">

                </div>

                <div>

                    <span class="lat">35.2548789</span>

                    <span class="lng">51.2547896</span>

                </div>

                <div>

                    <span class="speed"><b>50</b> km/h</span>

                </div>


            </div>

        </div>


        <section class="option-map">
            <div><a href="?logoutUser=1" class="logout" title="خروج از حساب کاربری"><i class="fas fa-sign-out-alt"></i></a></div>
            <div class="fly-to live-heart" title="مشاهده کامل نقشه"><span>&#9829;</span></div>
        </section>



    </div>

    <div class="menu">

        <div class="map-header">

            <div class="user-panel">
                <a href="" class="user-account" target="_blanck"><i class="fas fa-user"></i><span class="text-userPanel">پنل کاربری</span></a>

            </div>
            <div>
                <h3 class="logo">Dorano <b>GPS</b></h3>
            </div>
            <div><span class="close-menu">»</span></div>

        </div>

        <div class="map-body">

            <h4>مشخصات خودرو</h4>

            <div class="show-info-cars">

                <p class="showCartype">انتخاب خودرو :</p>
                <select class="textbox" name="select-box" id="cartype">

                    <?php
                    // chechStatus();
                    $phone_number = $_GET['map'];
                    $hashPhoneNumber = encrypt_decrypt($phone_number, 'decrypt');

                    $showInformationUser = UserInformation($hashPhoneNumber);

                    foreach ($showInformationUser as $index => $value) {

                    ?>

                        <option value="<?= $index ?>"><?= $value->carPlate ?></option>


                    <?php }

                    ?>

                </select>

            </div>

            <div hidden>

                <input type="text" name="idUser" id="idUser_car" class="ajax-idUser">
                <input type="text" class="phoneNumber">

            </div>

            <div class="ajax-idUser-error"></div>
            <div class="error-payment"></div>

            <div style="display: none;">
                <input type="text" data-jdp placeholder="لطفا یک تاریخ وارد نمایید" />
            </div>

            <div class="history-box">

                <p class="showHistory">نمایش مسیر پیموده شده :</p>


                <select class="textbox" name="" id="history">

                    <option value="0" selected>ردیابی آنلاین</option>

                    <option value="1">انتخاب تاریخ</option>

                </select>

                <div class="history-box-error"></div>



            </div>
            <div id="select-date" style="display:none; position: relative;">
                <p class="showHistory">انتخاب تاریخ :</p>
                <input type="text" name="dateP" value="" id="pcal" placeholder="" class="pdate textbox" readonly>
                <button class="slideToggle dateP">ثبت</button>
            </div>

            <div class="play-stop-car">
                <div class="slider-range">
                    <input type="range" min="1" max="100" value="50" class="slider" id="Range">
                    <input id="value-range" hidden></input>
                </div>
                <div class="play-stop">
                    <!-- <span><i class="fas fa-pause"></i></span> -->
                    <span class="icon-play-stop play" id="play-pause"><i class="fas fa-play"></i></span>
                    <span class="icon-play-stop" id="stop"><i class="fas fa-stop"></i></span>

                </div>
                <div class="time_date">

                </div>

                <div class="distance_location">

                </div>

            </div>


            <section class="check-limit" style="display: none;">
                <div class="limit-area">
                    <label for="status-limit-area">
                        <input type="checkbox" id="status-limit-area">
                        فعال کردن محدوده
                    </label>
                </div>
                <!--<div class="show-limit-inside">
                    <label for="show-limit-inside">
                        <input type="checkbox" id="show-limit-inside">
                        نمایش پیام در محدوده
                    </label>
                </div>
                <div class="show-limit-outside">
                    <label for="show-limit-outside">
                        <input type="checkbox" id="show-limit-outside">
                        نمایش پیام خارج از محدوده
                    </label>
                </div>
                <div class="message_show">

                </div>-->
            </section>

            <section class="addCars">

                <div class="add-edit">

                    <p class="slideToggle" id="addCarSlideToggle">افزودن<i class="fas fa-plus iconbtn"></i></p>

                    <p class="slideToggle" id="editCarSlideToggle">ویرایش<i class="fas fa-edit iconbtn"></i></i></p>

                    <p class="slideToggle" id="reporting-speed">گزارش گیری<i class="fas fa-list iconbtn"></i></i></p>

                    <p class="slideToggle" id="editUserInfoSlideToggle">ویرایش اطلاعات کاربر<i class="fas fa-edit iconbtn"></i></i></p>

                </div>

                <div class="addCarsInformation carsInformation" style="display: none;">

                    <form action="" method="post" id="addNewCar">

                        <section>

                            <div>

                                <label for=""> شناسه دستگاه : </label>

                                <input type="text" name="id_user" placeholder="شناسه دستگاه خود را وارد کنید ...">

                            </div>

                            <div>

                                <label for="">شماره همراه : </label>

                                <input type="text" name="phoneNumber" class="numberreadonly" value="<?= $hashPhoneNumber ?>" readonly>

                            </div>

                        </section>

                        <section>

                            <div>

                                <label for="">نوع خودرو : </label>

                                <input type="text" name="carType" placeholder="نوع خودرو را وارد کنید ...">

                            </div>

                            <div>

                                <label for="">پلاک خودرو : </label>

                                <input type="text" name="carPlate" placeholder="پلاک خودرو را وارد کنید ...">

                            </div>

                        </section>

                        <section>

                            <div hidden>


                                <input type="text" name="pass" value="<?php
                                                                        $pass = $value->pass;
                                                                        $unhash_pass = encrypt_decrypt($pass, 'decrypt');
                                                                        echo $unhash_pass;


                                                                        ?>" readonly>

                                <input type="text" class="name_family" name="name_family" value="<?= $value->name_family ?>" readonly>

                            </div>

                        </section>
                        <div class="btneditdelete">

                            <input type="submit" id="addbtn" class="btn" value="ثبت خودرو">
                        </div>
                    </form>

                    <div class="ajaxResultAddNewCar">



                    </div>

                </div>

                <div class="carsInformation editCarsInformation" style="display: none;">

                    <form action="" method="post" id="editCar">

                        <section>

                            <div>

                                <label for=""> شناسه دستگاه : </label>

                                <input type="text" name="id_useredit" class="user_id" placeholder="شناسه دستگاه خود را وارد کنید ...">

                            </div>

                            <div>

                                <label for="">شماره همراه : </label>

                                <input type="text" name="phoneNumberedit" class="numberreadonly" value="<?= $hashPhoneNumber ?>" readonly>

                            </div>

                        </section>

                        <section>


                            <div style="display: block; width:100%">

                                <label for="">پلاک خودرو : </label>

                                <input type="text" name="carPlateedit" class="carPlate" placeholder="پلاک خودرو را وارد کنید ..." style=" width:95%">

                            </div>

                        </section>

                        <section>

                            <div hidden>



                                <input type="text" name="idedit" class="idedit" value="" readonly>

                            </div>

                        </section>

                        <div class="btneditdelete">

                            <input type="submit" id="editbtn" name="editCar" class="btn" value=" ویرایش">

                            <input type="submit" id="deletebtn" name="deleteCar" class="btn" value="حذف ">

                        </div>



                    </form>

                    <div class="ajaxResultEditCar">



                    </div>

                </div>

                <div class="carsInformation editUserInformation" style="display: none;">

                    <form action="" method="post" id="editUserInfo">

                        <section>

                            <div>

                                <label for=""> نام و نام خانوادگی : </label>

                                <input type="text" name="nameUser" value="<?= $value->name_family ?>" class="user_id" placeholder="شناسه دستگاه خود را وارد کنید ...">

                            </div>

                            <div>

                                <label for="">شماره همراه : </label>

                                <input type="text" name="phoneNumberedit" class="numberreadonly" value="<?= $hashPhoneNumber ?>" readonly>

                            </div>

                        </section>

                        <section>

                            <div style="display: block; width:100%">

                                <label for="">کلمه عبور : </label>

                                <input type="text" name="passUser" class="carPlate" value="<?php
                                                                                            $pass = $value->pass;
                                                                                            $unhash_pass = encrypt_decrypt($pass, 'decrypt');
                                                                                            echo $unhash_pass;


                                                                                            ?>" placeholder="پلاک خودرو را وارد کنید ..." style=" width:95%">

                            </div>

                        </section>

                        <section>


                        </section>

                        <div class="btneditdelete">

                            <input type="submit" id="editUserbtn" name="editUser" class="" value="ذخیره">


                        </div>



                    </form>

                    <div class="ajaxResultEditCar">



                    </div>

                </div>

                <div class="carsInformation reporting-speed" style="display: none;">

                    <form action="" method="" id="reporting-speed-form">
                        <p class="title-box-edit">گزارش گیری محدودیت سرعت</p>
                        <input type="text" name="idUser" class="ajax-idUser" hidden>
                        <section>

                            <div>

                                <label for=""> تاریخ شروع : </label>

                                <input type="text" name="date_start" id="date_start" value="" class="pdate textbox" placeholder="تاریخ شروع ..." readonly style="width: 80%;">

                            </div>

                            <div>

                                <label for="">تاریخ پایان : </label>

                                <input type="text" name="date_end" class="pdate textbox" id="date_end" placeholder="تاریخ پایان ..." value="" readonly style="width: 80%;">

                            </div>

                        </section>

                        <section>

                            <div style="display: block; width:100%">

                                <label for="">سرعت : </label>

                                <input type="text" name="speed_check" id="speed_check" class="" placeholder=" سرعت ..." value="" style="width: 95%;">

                            </div>

                        </section>

                        <section>


                        </section>

                        <div class="btneditdelete">

                            <input type="button" id="reporting-speed-send" class="" value="ارسال">
                            <input type="button" class="back_orange stop-reporting" value="اتمام گزارش گیری ">


                        </div>



                    </form>

                    <div class="ajaxResultEditCar">



                    </div>

                </div>





            </section>

        </div>

    </div>



    <div class="mapContainer">

        <!-- <div id="map" style="width: 100%; height: 700px;"></div> -->
        <div id="map" style="width: 100%; height: 700px; background: #eee; border: 2px solid #aaa;"></div>

    </div>

    <img src="assets/css/images/2340040-200.png" class="currentLocation" alt="">

    </div>


    <div class="modal-userPanel" style="display: none;">
        <div class="modal-box-userPanel">
            <div class="modal-title">
                <span class="close">X</span>
                <h4 class="">پنل کاربر</h4>
            </div>

            <form action="<?= BASE_URL . 'process/userAccount-payment.php' ?>" method="post" target="_blanck">
                <div class="table-userPanel">
                    <table>
                        <tr class="header-userpanel">
                            <th style="width: 5%;">ردیف</th>
                            <th><span class="response-table">پلاک خودرو</span></th>
                            <th>شناسه دستگاه</th>
                            <th><span class="response-table">زمان باقی مانده</span></th>
                            <th>وضعیت</th>
                            <th style="width: 5%;">انتخاب</th>
                        </tr>
                        <?php
                        // chechStatus();
                        $phone_number = $_GET['map'];
                        $hashPhoneNumber = encrypt_decrypt($phone_number, 'decrypt');

                        $showInformationUserPanel = UserInformation($hashPhoneNumber);

                        foreach ($showInformationUserPanel as $indexUser => $valueUser) {
                        ?>
                            <tr class="lenght-row body-userpanel">
                                <td><?= $indexUser + 1 ?></td>
                                <td style="width: 25%;"><span class="response-table-carplate"><?= $valueUser->carPlate ?></span></td>
                                <td><?= $valueUser->id_user ?></td>
                                <td style="width: 15%;"><span class="response-table-time"><?php
                                                                                            $data = $valueUser->payment_day;
                                                                                            $verify = $valueUser->verified;
                                                                                            // $admin_verify = $valueUser->admin_verify;
                                                                                            $day;
                                                                                            $month;
                                                                                            if ($data >= 0) {
                                                                                                $month = floor($data / 30);
                                                                                                $day = $data % 30;
                                                                                                if ($data == 0) {
                                                                                                    $day = 0;
                                                                                                }
                                                                                                if ($month == 0) {
                                                                                                    echo ($day . ' روز ');
                                                                                                } elseif ($day == 0) {
                                                                                                    echo ($month . ' ماه ');
                                                                                                } else {
                                                                                                    echo ($month . ' ماه ' . ' , ' . $day . ' روز ');
                                                                                                }
                                                                                            }

                                                                                            ?></span></td>
                                <td>
                                    <ul>
                                        <li>
                                            <div class="stutus <?= $verify ? 'active' : '' ?>">
                                                <?php

                                                if ($verify) {
                                                    echo "فعال";
                                                } else {
                                                    echo "غیرفعال";
                                                }
                                                ?>
                                            </div>
                                        </li>
                                    </ul>
                                </td>


                                <td><input type="checkbox" class="inactivelist" name="id-check[]" value="<?= $valueUser->id_user ?>"></td>
                                <td hidden><input type="text" name="phoneNumber_payment" value="<?= $valueUser->phoneNumber ?>"></td>

                            </tr>
                        <?php } ?>


                    </table>
                </div>
                <div class="footer_userpanel">

                    <select class="textbox change-time-payment" name="time-payment" id="time-payment">
                        <option value="1">شش ماهه</option>
                        <option value="2">یک ساله</option>
                    </select>
                    <input name="price_payment" class="change-result-payment " readonly></input>

                </div>
                <div hidden>
                    <input type="submit" value="پرداخت" class="btn-payment" disabled>
                </div>
            </form>
        </div>
    </div>


    <div class="modal-limit-area" style="display: none;">
        <div class="modal-box-limit-area">
            <div class="modal-title">
                <span class="close close-limit">X</span>
                <h4 class="">محدوده</h4>
            </div>
            <div class="modal-body">
                <!--<div>
                    <label for="">پیام در محدوده</label>
                    <textarea name="" id="limit_area_message_inside" cols="80" rows="3" style="width: 100%;"></textarea>
                </div>-->
                <!--<div>
                    <label for="">پیام خارج از محدوده</label>
                    <textarea name="" id="limit_area_message_outside" cols="80" rows="3" style="width: 100%;"></textarea>
                </div>-->
                <div>
                    <label for="status-limit-area-one"> <input type="checkbox" name="" id="status-limit-area-one"> فعال کردن محدوده</label>

                </div>
            </div>
            <div class="modal-footer text-left">
                <button type="button" class="btn-save-message">ذخیره</button>
            </div>
        </div>
    </div>



    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js" integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA==" crossorigin=""></script>


    <script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.min.js"></script>
    <script src="assets/js/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/fa.js"></script>
    <script src="assets/js/main.js<?= "?v=" . rand(99, 99999999) ?>"></script>

    <script src="assets/js/datePicker/js-persian-cal.min.js<?= "?v=" . rand(99, 99999999) ?>"></script>
    <script src="assets/js/datePicker/jalalidatepicker.min.js<?= "?v=" . rand(99, 99999999) ?>"></script>



    <script>
        $(document).ready(function() {
            $('.fly-to').on('click', function() {
                $(this).toggleClass('live-heart');
            });


            var objCal1 = new AMIB.persianCalendar('pcal');
            var objCal1 = new AMIB.persianCalendar('date_end');
            var objCal1 = new AMIB.persianCalendar('date_start');

            
            // jalaliDatepicker.startWatch({
            //     minDate: "attr",
            //     maxDate: "attr"
            // }); 

            

            $(".close").click(function() {
                $(".modal-userPanel").fadeOut(200);
            });
            $(".close-limit").click(function() {
                $(".modal-limit-area").fadeOut(200);
            });


            $('.user-account').click(function(e) {
                e.preventDefault();
                $('.modal-userPanel').fadeIn(200);
            });


            $('.h-menu').click(function() {
                $('.menu').show("slide");
            });

            $('.close-menu').click(function() {
                $('.menu').hide("slide");
            });

            // ********* play and stop and range for car *******
            var slider_range = $('#Range');
            var output = $('#value-range');
            output.val(slider_range.val());

            slider_range.on('input', function() {
                output.val($(this).val());
            });





            // محاسبه و نمایش قیمت در پنل کاربری
            function Calculator() {
                var month_6 = 100000;
                var year_1 = 200000;
                $('.inactivelist').change(function() {
                    var length_checkbox = $(".inactivelist:checked").length;

                    if (length_checkbox > 0) {
                        $('.btn-payment').removeAttr('disabled');
                        $('#time-payment').on('change', function() {
                            var month_calc = length_checkbox * month_6;
                            var year_calc = length_checkbox * year_1;
                            var month_toLocalString = month_calc.toLocaleString();
                            var year_toLocalString = year_calc.toLocaleString();

                            var select_changePayment = $('#time-payment option:selected').text();

                            if (select_changePayment == 'شش ماهه') {
                                $('.change-result-payment').val(month_toLocalString + ' تومان  ');
                            } else if (select_changePayment == 'یک ساله') {
                                $('.change-result-payment').val(year_toLocalString + ' تومان ');
                            }

                        }).trigger("change");
                    } else {
                        $('.change-result-payment').val('');
                        $('.btn-payment').attr('disabled', true);
                        $('#time-payment').off('change');
                    }
                });

            }

            Calculator();

            // فعال‌سازی Select2 روی انتخاب خودرو با پشتیبانی RTL و فارسی
        (function initSelect2CarList() {
                var $carSelect = $('#cartype');
                if ($carSelect.length === 0 || !$.fn.select2) return;
                $carSelect.select2({
                    dir: 'rtl',
                    width: '100%',
                    language: 'fa',
            dropdownParent: $('.show-info-cars'),
            minimumResultsForSearch: 0,
            dropdownCssClass: 'car-dropdown'
                });
            })();

            // نمایش موقیت خود فرد
            $('img.currentLocation').click(function() {
                locate();
            });

            $('#addCarSlideToggle').click(function() {

                $('.addCarsInformation').slideToggle(200);

                $('.editCarsInformation').hide();
                $('.editUserInformation').hide();
                $('.reporting-speed').hide();
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }

            });
            $('#editUserInfoSlideToggle').click(function() {

                $('.editUserInformation').slideToggle(200);

                $('.addCarsInformation').hide();

                $('.editCarsInformation').hide();
                $('.reporting-speed').hide();
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }

            });
            $('#reporting-speed').click(function() {

                $('.reporting-speed').slideToggle(200);

                $('.addCarsInformation').hide();

                $('.editCarsInformation').hide();
                $('.editUserInformation').hide();
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }

            });


            // ویرایش اطلاعات خودرو
            $('#editCarSlideToggle').click(function() {
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }
                $('.editCarsInformation').slideToggle(200);
                $('.editUserInformation').hide();

                $('.addCarsInformation').hide();
                $('.reporting-speed').hide();

                $('#cartype').on('change', function() {
                    var cartype = $('#cartype option:selected');
                    var resultId = $('.ajax-idUser').val();
                    var resultIdError = $('.ajax-idUser-error');

                    $.ajax({
                        url: '<?= BASE_URL . 'process/searchIdUser.php' ?>',
                        data: {
                            send: cartype.text()
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(data) {

                            var json = $.parseJSON(data);
                            $('.user_id').val(json.id_user);
                            $('.carPlate').val(json.carPlate);
                            $('.idedit').val(json.id);

                        },

                        error: function(xhr, ajaxoptions, throwmerror) {

                            console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                        }

                    });

                }).trigger("change");

            });


            // show information user and show location on map


            var marker;
            var live_marker;
            var live_marker_flyTo;
            var verified;
            var payment;
            var lat_old_2 = 0;
            var lng_old_2 = 0;
            $('#cartype').on('change', function() {
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }
                $('#history').val($('#history > option:first').val());
                var cartype = $('#cartype option:selected');



                var resultId = $('.ajax-idUser');
                var Id = $('.ajax-id');
                var resultIdError = $('.ajax-idUser-error');

                $.ajax({
                    url: '<?= BASE_URL . 'process/searchIdUser.php' ?>',
                    data: {
                        send: cartype.text()
                    },
                    type: 'post',
                    dataType: 'json',
                    success: function(data) {

                        var json = $.parseJSON(data);

                        resultId.val(json.id_user);
                        verified = json.verified;
                        payment = json.payment_day;



                        var timeOutLiveLocation;




                        function showLocation() {
                            $.ajax({
                                url: '<?= BASE_URL . 'process/sendLocationInMap.php' ?>',
                                data: {
                                    send: resultId.val()
                                },
                                type: 'post',
                                dataType: 'json',
                                success: function(data) {
                                    json_id = $.parseJSON(data);

                                    if ($('.fly-to').hasClass('live-heart')) {

                                        live_marker_flyTo = myMap.flyTo([json_id[1].lat, json_id[1].lng], 16);
                                    }

                                    if (json_id.length < 2) {

                                        clearInterval(timeOutLiveLocation);
                                        myMap.removeLayer(marker);
                                        myMap.removeLayer(live_marker);
                                        resultIdError.html("<p class='error'>هیچ موقعیتی برای این خودرو یافت نشد ...</p>");
                                        $('#history').attr('disabled', 'disabled');
                                    } else {
                                        $('#history').removeAttr('disabled');
                                        var lat = json_id[1].lat;
                                        var lng = json_id[1].lng;

                                        var lat_old = json_id[0].lat;
                                        var lng_old = json_id[0].lng;

                                        if (lat == lat_old_2 || lng == lng_old_2) {
                                            myMap.addLayer(live_marker);
                                        }

                                        if (lat != lat_old_2 || lng != lng_old_2) {
                                            lat_old_2 = lat;
                                            lng_old_2 = lng;



                                            if (marker) {
                                                myMap.removeLayer(marker);
                                                myMap.removeLayer(live_marker);
                                            }
                                            marker = new L.marker([lat, lng], {
                                                // icon: liveIcon,
                                                // rotationAngle: 115

                                            });

                                            live_marker = L.canvasMarker(L.latLng(lat, lng), {
                                                radius: 20,
                                                prevLatlng: L.latLng(lat_old, lng_old), //previous point
                                                img: {
                                                    url: 'assets/css/images/live-location-img.png',
                                                    size: [30, 35],
                                                    rotate: 0
                                                },
                                            }).addTo(myMap);

                                            marker.setLatLng([lat, lng]).update();
                                        }

                                        resultIdError.html("");
                                        $('.lat').html("");
                                        $('.lng').html("");
                                        $('.speed b').html("");
                                        $('.speed b').html(json_id[1].speed);
                                        $('.lat').html(json_id[1].lat);
                                        $('.lng').html(json_id[1].lng);

                                    }

                                },

                                error: function(xhr, ajaxoptions, throwmerror) {

                                    resultIdError.html("<p class='error'>هیچ موقعیتی برای این خودرو یافت نشد ...</p>");
                                    $('#history').attr('disabled', 'disabled');
                                    $('.icon-play-stop').css("pointer-events", "none");
                                    if (marker) {
                                        myMap.removeLayer(marker);
                                        myMap.removeLayer(live_marker);

                                    }


                                }
                            });
                        }

                        $('#history').on('change', function() {
                            if (featureGroup != undefined) {
                                featureGroup.clearLayers();
                            }
                            var select_his = $('#history option:selected').val();
                            if (select_his == 0) {
                                $('#select-date').fadeOut(200);
                                $('.fly-to').addClass('live-heart');
                                showLocation();



                                if ((verified == 1 && payment > 0) || verified == 2) {
                                    timeOutLiveLocation = setInterval(showLocation, 5000);
                                    $('.error-payment').html('');
                                } else {
                                    clearInterval(timeOutLiveLocation);
                                    $('.error-payment').html("<p class='error'>از طریق پنل کاربری اشتراک خود را پرداخت کنید</p>");
                                }
                                $('.play-stop-car').css('display', 'none');
                                $('.history-box-error').empty();
                                $('#play-pause').removeClass('pause');
                                $('#play-pause').addClass('play');
                                $('#play-pause').empty();
                                $('#play-pause').append("<i class='fas fa-play'></i>");
                                $('.icon-play-stop').css("pointer-events", "none");
                                if (marker_play != undefined) {
                                    myMap.removeLayer(marker_play)
                                }
                                //typeof(marker_play) != undefined ? myMap.removeLayer(marker_play): '';
                                if (marker_oneLocation != undefined) {
                                    myMap.removeLayer(marker_oneLocation)
                                }
                                // flag_def_undef == 1 ? myMap.removeLayer(marker_oneLocation) : '';

                            } else if ((select_his == 1)) {

                                $('#select-date').fadeIn(200);
                                $('.fly-to').removeClass('live-heart');

                                clearInterval(timeOutLiveLocation);
                                myMap.removeLayer(live_marker);
                                myMap.removeLayer(live_marker_flyTo);
                                flag_def_undef = 1;

                                $('.play-stop-car').css('display', 'block');

                            }
                        }).trigger("change");


                    },

                    error: function(xhr, ajaxoptions, throwmerror) {

                        resultIdError.html("<p class='error'>هیچ موقعیتی یافت نشد ...</p>");

                    }

                });

            }).trigger("change");



            // // add NewCar

            $('#addNewCar').submit(function(e) {

                e.preventDefault();
                var form = $(this);
                var ResultAddNewCar = $('.ajaxResultAddNewCar');
                $.ajax({
                    url: '<?= BASE_URL . 'process/addNewCar.php' ?>',
                    data: form.serialize(),
                    type: 'post',
                    success: function(response) {
                        ResultAddNewCar.html(response);
                        var resultajax = $('.ajaxResultAddNewCar p');

                        if (resultajax.hasClass('success')) {
                            setTimeout(function() {
                                location.reload()
                            }, 500);
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });

            });


            // // edit Car

            $('#editbtn').click(function(e) {

                e.preventDefault();
                var form = $('#editCar');
                var ResultAddNewCar = $('.ajaxResultEditCar');
                var Result = form.serialize();
                $.ajax({
                    url: '<?= BASE_URL . 'process/editCar.php' ?>',
                    data: form.serialize(),
                    type: 'post',
                    success: function(response) {
                        ResultAddNewCar.html(response);
                        var resultajax = $('.ajaxResultEditCar p');

                        if (resultajax.hasClass('success')) {
                            setTimeout(function() {
                                location.reload()
                            }, 500);
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            });



            $('#editUserbtn').click(function(e) {

                e.preventDefault();
                var form = $('#editUserInfo');
                var ResultAddNewCar = $('.ajaxResultEditCar');
                var Result = form.serialize();
                $.ajax({
                    url: '<?= BASE_URL . 'process/editUserInfo.php' ?>',
                    data: form.serialize(),
                    type: 'post',
                    success: function(response) {
                        ResultAddNewCar.html(response);
                        var resultajax = $('.ajaxResultEditCar p');

                        if (resultajax.hasClass('success')) {
                            setTimeout(function() {
                                location.reload()
                            }, 500);
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            });




            // // delete Car
            $('#deletebtn').click(function(e) {
                e.preventDefault();
                var inputiduser = $('.user_id');
                var ResultAddNewCar = $('.ajaxResultEditCar');
                $.ajax({
                    url: '<?= BASE_URL . 'process/deleteCar.php' ?>',
                    data: {
                        iduser: inputiduser.val()
                    },
                    type: 'post',
                    success: function(response) {
                        ResultAddNewCar.html(response);
                        var resultajax = $('.ajaxResultEditCar p');

                        if (resultajax.hasClass('success')) {
                            setTimeout(function() {
                                location.reload()
                            }, 500);
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            });



            var stopIcon = L.icon({
                iconUrl: 'assets/css/images/stop_img.png',
                iconSize: [22, 22], // size of the icon
            });


            $('#play-pause').click(function() {

                if (!$(this).hasClass('pause')) {
                    $(this).removeClass('play');
                    $(this).addClass('pause');
                    $(this).empty();
                    $(this).append("<i class='fas fa-pause'></i>");

                } else {
                    $(this).removeClass('pause');
                    $(this).addClass('play');
                    $(this).empty();
                    $(this).append("<i class='fas fa-play'></i>");
                }

            });



            var marker_play;
            var marker_oneLocation;


            /*create array:*/
            var flag = 1;
            var flag_def_undef = 0;
            var layers = [];
            var latlng_line = [];
            var myGroup;
            var json;
            var polyline;
            var arrow_polyline;
            var speed_car = 50;







            $('.dateP').on('click', function() {
                var IdUser = $('.ajax-idUser');
                var select_history = $('#pcal');

                if (select_history.val() != '') {



                    $.ajax({
                        url: '<?= BASE_URL . 'process/searchHistory.php' ?>',
                        data: {
                            send_id: IdUser.val(),
                            send_history: select_history.val()
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(data) {
                            json = $.parseJSON(data);
                            if (json.length > 0) {
                                myMap.flyTo([json[0].lat, json[0].lng], 10);
                            }

                            $('.dateP').click(function() {
                                layers = [];
                                json = [];
                                y = 0;
                                latlng_line = [];
                                myGroup.clearLayers();
                                myMap.removeLayer(polyline);
                                myMap.removeLayer(arrow_polyline);
                                typeof(marker_play) != "undefined" ? myMap.removeLayer(marker_play): '';
                                typeof(marker_oneLocation) != "undefined" ? myMap.removeLayer(marker_oneLocation): '';

                                $('.history-box-error').empty();
                            });

                            $('#history').change(function() {
                                if ($('#history option:selected').val() == 0 || $('#history option:selected').val() == 1) {


                                    layers = [];
                                    json = [];
                                    y = 0;
                                    latlng_line = [];
                                    myGroup.clearLayers();
                                    myMap.removeLayer(polyline);
                                    myMap.removeLayer(arrow_polyline);
                                    typeof(marker_play) != "undefined" ? myMap.removeLayer(marker_play): '';
                                    typeof(marker_oneLocation) != "undefined" ? myMap.removeLayer(marker_oneLocation): '';

                                    $('.history-box-error').empty();
                                }
                            });

                            $('#cartype').on('change', function() {
                                json = [];
                            });
                            for (var i = 0; i < json.length; i++) {

                                if (json[i].speed == 0 && flag == 1) {

                                    var layer = new L.marker([json[i].lat, json[i].lng], {
                                        icon: stopIcon
                                    });
                                    layers.push(layer);
                                    flag = 0;
                                }
                                if (json[i].speed > 0) {
                                    flag = 1;
                                }
                            }

                            myGroup = L.layerGroup(layers);
                            myMap.addLayer(myGroup);


                            $.each(json, function(key, value) {

                                var result_latlng = [parseFloat(value.lat), parseFloat(value.lng)];
                                latlng_line.push(result_latlng);

                            });



                            polyline = L.polyline(latlng_line, {
                                color: '#00a8ff',
                                opacity: 0.9,
                                smoothFactor: 0,
                                weight: 4,
                                dashArray: '10,10',
                                lineJoin: 'round'
                            }).addTo(myMap);
                            // draw 1 arrows per line
                            arrow_polyline = L.featureGroup(getArrows(latlng_line, 'red', 1, myMap)).addTo(myMap);

                            if (json.length == 0 || json.length == "undefined") {
                                $('.history-box-error').html("<p class='error'>در این تاریخ مسیری توسط خودرو پیموده نشده </p>");
                                $('.icon-play-stop').css("pointer-events", "none");
                                typeof(marker_play) != "undefined" ? myMap.removeLayer(marker_play): '';
                                typeof(marker_oneLocation) != "undefined" ? myMap.removeLayer(marker_oneLocation): '';


                            }
                            if (json.length > 1) {
                                $('.icon-play-stop').css("pointer-events", "visible");
                                $('.history-box-error').html('');

                            }

                            if (json.length > 0) {
                                if (typeof(marker_oneLocation) == "undefined" || flag_def_undef == 1) {
                                    marker_oneLocation = L.canvasMarker(L.latLng(json[0].lat, json[0].lng), {
                                        radius: 20,
                                        prevLatlng: L.latLng(json[0].lat, json[0].lng), //previous point
                                        img: {
                                            url: 'assets/css/images/live-location-img.png',
                                            size: [30, 35],
                                            rotate: 0
                                        },
                                    });
                                    myMap.addLayer(marker_oneLocation);
                                }
                            }


                            $('#Range').on('change', function() {
                                speed_car = $('#value-range').val();
                                $('#play-pause').removeClass('pause');
                                $('#play-pause').addClass('play');
                                $('#play-pause').empty();
                                $('#play-pause').append("<i class='fas fa-play'></i>");

                            });

                            var y = 0;

                            $('#stop').click(function() {
                                y = 0;
                                myMap.removeLayer(marker_play);
                                myMap.addLayer(marker_oneLocation);
                            });
                            if (json != false) {

                                var result_created_at = json[0].created_at;
                                var time_history = result_created_at.slice(11, 19);

                                var year_history = Number(result_created_at.slice(0, 4));
                                var month_history = Number(result_created_at.slice(5, 7));
                                var day_history = Number(result_created_at.slice(8, 10));
                                var SolarHistory = gregorian_to_jalali(year_history, month_history, day_history).join('/');

                                $('.time_date').html(time_history + ' ' + SolarHistory + '  <span style="color:#01a3a4; margin:0 5px;">' + json[0].speed + '</span>km/h  ');
                            }





                            $('#play-pause').on('click', function() {

                                var myTimeOut = setInterval(run_car, (speed_car * 20));




                                function run_car() {

                                    if (y >= (json.length - 1) || $('#play-pause').hasClass('play')) {
                                        clearInterval(myTimeOut);
                                        if (y >= (json.length - 1)) {
                                            y = 0;
                                            myMap.removeLayer(marker_play);
                                            myMap.addLayer(marker_oneLocation);
                                        }
                                        //
                                        $('#play-pause').removeClass('pause');
                                        $('#play-pause').addClass('play');
                                        $('#play-pause').empty();
                                        $('#play-pause').append("<i class='fas fa-play'></i>");
                                    } else {
                                        y++;

                                        if (typeof(marker_play) != "undefined" || flag_def_undef == 1) {
                                            myMap.removeLayer(marker_oneLocation);
                                        }

                                        typeof(marker_play) != "undefined" ? myMap.removeLayer(marker_play): '';


                                        marker_play = L.canvasMarker(L.latLng(json[y].lat, json[y].lng), {
                                            radius: 20,
                                            prevLatlng: L.latLng(json[y - 1].lat, json[y - 1].lng), //previous point
                                            img: {
                                                url: 'assets/css/images/live-location-img.png',
                                                size: [30, 35],
                                                rotate: 0
                                            },
                                        });


                                        myMap.addLayer(marker_play);

                                        var result_created_at_y = json[y].created_at;
                                        var time_history_y = result_created_at_y.slice(11, 19);
                                        var year_history_y = Number(result_created_at_y.slice(0, 4));
                                        var month_history_y = Number(result_created_at_y.slice(5, 7));
                                        var day_history_y = Number(result_created_at_y.slice(8, 10));
                                        var SolarHistory_y = gregorian_to_jalali(year_history_y, month_history_y, day_history_y).join('/');

                                        $('.time_date').html(time_history_y + ' ' + SolarHistory_y + '  <span style="color:#01a3a4; margin:0 5px;">' + json[y].speed + '</span>km/h  ');



                                    }
                                }


                            });

                        },
                        error: function(xhr, ajaxoptions, throwmerror) {
                            console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                        }
                    });
                } else {
                    alert(' فیلد تاریخ خالی می باشد!')
                }

            })
            var featureGroup;
            $('#reporting-speed-send').on('click', function() {
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                }

                var date_start = $('#date_start');
                var date_end = $('#date_end');
                var speed_check = $('#speed_check');
                $.ajax({
                    url: '<?= BASE_URL . 'process/reporting_log_speed.php' ?>',
                    data: $('#reporting-speed-form').serialize(),
                    type: 'post',
                    dataType: 'json',
                    success: function(data) {
                        var marker_reporting;
                        var myIcon = L.icon({
                            iconUrl: 'assets/css/images/marker-icon.png',
                            iconSize: [25, 40],
                            iconAnchor: [27, 50],
                            popupAnchor: [-3, -76],
                            shadowUrl: 'assets/css/images/marker-shadow.png',
                            shadowSize: [25, 40],
                            shadowAnchor: [22, 50]
                        });

                        featureGroup = L.featureGroup();

                        if (data && data != 'empty') {

                            var lat_reporting = data[0].lat;
                            var lng_reporting = data[0].lng;
                            $.each(data, function(key, value) {
                                marker_reporting = L.marker([value.lat, value.lng], {
                                    icon: myIcon,
                                    // rotationAngle: 115

                                });
                                var year = Number(value.created_at.slice(0, 4));
                                var month = Number(value.created_at.slice(5, 7));
                                var day = Number(value.created_at.slice(8, 10));
                                var reporting_time = gregorian_to_jalali(year, month, day).join('/');
                                var data_tooltip = reporting_time + " <br> <p style='direction: ltr'>" + value.speed + " km/h </p>";

                                marker_reporting.bindTooltip(data_tooltip, {
                                    direction: 'right',
                                    offset: [58, -38],
                                    permanent: true
                                }).openTooltip();

                                featureGroup.addLayer(marker_reporting);
                            });

                            featureGroup.addTo(myMap);
                            $('.fly-to').removeClass('live-heart');
                            myMap.flyTo([lat_reporting, lng_reporting], 12);

                        } else if (data == 'empty') {
                            alert('فیلد مورد نظر خالی میباشد!');
                        } else {
                            alert('در بازه زمانی و سرعت وارد شده اطلاعاتی یافت نشد!');
                        }

                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                    }
                });
            });

            $('.stop-reporting').click(function() {
                if (featureGroup != undefined) {
                    featureGroup.clearLayers();
                    $('.fly-to').addClass('live-heart');
                }
            });




            // mGroup.pm.enable();


            myMap.pm.addControls({
                drawMarker: false,
                drawCircleMarker: false,
                drawCircle: false,
                drawPolygon: true,
                editMode: true,
                drawPolyline: false,
                cutPolygon: false,
                rotateMode: false,
                dragMode: false,
                oneBlock: true,
                removalMode: true,
            });



            myMap.on('pm:globaleditmodetoggled', function(e) {
                //  console.log(e);
            });

            myMap.on('pm:globalremovalmodetoggled', (e) => {
                // console.log(e);
            });




            myMap.pm.enableDraw('Polygon', {
                allowSelfIntersection: false
            });
            myMap.pm.disableDraw('Polygon');

            myMap.on('pm:create', function(e) {
                var layer = '';
                var shape = '';
                var shape_for_db = '';
                var shape_result = '';


                var type = e.layerType;
                layer = e.layer;
                shape = layer.toGeoJSON();
                shape_for_db = JSON.stringify(shape);
                shape_result = JSON.parse(shape_for_db);
                var id_user = $('input[name=idUser]').val();
                //var limit_area_message_inside = $('#limit_area_message_inside');
                //var limit_area_message_outside = $('#limit_area_message_outside');

                if (shape_result) {
                    $(".modal-limit-area").fadeIn(200);
                    $('.btn-save-message').on('click', function() {
                        var status_limit_area = '';
                        if ($('#status-limit-area-one').is(':checked')) {
                            status_limit_area = 1;
                        } else {
                            status_limit_area = 0;
                        }
                        $.ajax({
                            url: '<?= BASE_URL . 'process/save_limit_area.php' ?>',
                            data: {
                                shape_result: shape_result,
                                id_user: id_user,
                                status: status_limit_area
                                // limit_area_message_inside: limit_area_message_inside.val(),
                                // limit_area_message_outside: limit_area_message_outside.val()
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(data) {

                                if (data === 'ok') {
                                    // show success message after modal-title
                                    $('.modal-limit-area .modal-title').after('<div class="success">محدوده با موفقیت ذخیره شد</div>');

                                    if (status_limit_area == 1) {
                                        $('#status-limit-area').prop('checked', true);
                                    }
                                    // setTimeOut
                                    setTimeout(function() {
                                        $(".modal-limit-area").fadeOut(200);
                                        $('.check-limit').show(100);
                                        //limit_area_message_inside.text('');
                                        //limit_area_message_outside.text('');
                                        $('.success').remove();
                                        //location.reload();
                                    }, 1000);
                                }

                            },
                            error: function(xhr, ajaxoptions, throwmerror) {
                                console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                            }
                        });
                    });
                }


                e.layer.on('pm:markerdragend', function(e) {
                    // console.log(e);
                });

                e.layer.on('pm:update', function(e) {
                    // console.log(e);
                });

                e.layer.on('pm:cut', function(e) {
                    // console.log(e);
                });
            });


            myMap.on('pm:remove', function(e) {
                // console.log(e);
                var id_user = $('input[name=idUser]').val();
                var layer = e.layer;
                var shape_data_remove = layer.toGeoJSON();

                $.ajax({
                    url: '<?= BASE_URL . 'process/remove_geojson.php' ?>',
                    data: {
                        geojson_remove: shape_data_remove,
                        id_user: id_user
                    },
                    type: 'post',
                    dataType: 'json',
                    success: function(data) {
                        if (data === 'ok') {
                            alert('محدوده با موفقیت حذف شد');
                            location.reload();
                        }
                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                    }
                });
            });


            myMap.on('pm:drawstart', function(e) {
                // console.log('drawstart');
                var layer = e.workingLayer;
                layer.on('pm:vertexadded', function(e) {
                    // console.log('vertexadded');
                });
                layer.on('pm:centerplaced', function(e) {
                    // console.log('centerplaced1');
                });
            });



            $('#status-limit-area').on('change', function() {
                var status_area = '';
                if ($('#status-limit-area').is(':checked')) {
                    status_area = 1;
                } else {
                    status_area = 0;
                }
                var id_user = $('input[name=idUser]').val();
                $.ajax({
                    url: '<?= BASE_URL . 'process/set_flag_status_area.php' ?>',
                    data: {
                        id_user: id_user,
                        status_area: status_area
                    },
                    type: 'post',
                    dataType: 'html',
                    beforeSend: function() {
                        $('#status-limit-area').prop('disabled', true);
                    },
                    complete: function() {
                        $('#status-limit-area').prop('disabled', false);
                    },
                    success: function(data) {
                        if (status_area == 1) {
                            // add polygon in myMap
                            get_limit_area();
                        } else {
                            // remove polygon in myMap
                            myMap.eachLayer(function(layer) {
                                if (layer instanceof L.Polygon) {
                                    myMap.removeLayer(layer);
                                }
                            });

                        }


                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                    }
                });
            });



            $('#cartype').on('change', function() {
                var timeout_limit_area = setTimeout(get_limit_area, 2000);

            }).trigger('change');

            function get_limit_area() {
                var id_user = $('#idUser_car').val();
                $.ajax({
                    url: '<?= BASE_URL . 'process/get_limit_area.php' ?>',
                    data: {
                        id_user: id_user
                    },
                    type: 'post',
                    dataType: 'json',
                    success: function(data) {
                        // remove all geometry
                        myMap.eachLayer(function(layer) {
                            if (layer instanceof L.Polygon) {
                                myMap.removeLayer(layer);
                            }
                        });
                        if (data != 'error') {
                            if (data[0].status_limit_area == 1) {
                                $('#status-limit-area').prop('checked', true);
                                $('#status-limit-area-one').prop('checked', true);
                            } else {
                                $('#status-limit-area').prop('checked', false);
                                $('#status-limit-area-one').prop('checked', false);
                            }
                            $('.check-limit').show();
                            $.each(data, function(key, value) {
                                var geometry = JSON.parse(value.geometry);
                                const geoJsonData = {
                                    type: 'FeatureCollection',
                                    features: [{
                                        type: 'Feature',
                                        properties: {
                                            id: value.limitarea_id
                                        },
                                        geometry: {
                                            type: geometry.type,
                                            coordinates: geometry.coordinates,
                                        },
                                    }, ],
                                };

                                const theCollection = L.geoJson(geoJsonData, {
                                    pointToLayer: (feature, latlng) => {
                                        if (feature.properties.customGeometry) {
                                            return new L.Circle(latlng, feature.properties.customGeometry.radius);
                                        } else {
                                            return new L.Marker(latlng);
                                        }
                                    },
                                    onEachFeature: (feature, layer) => {
                                        layer.addTo(myMap);
                                    },
                                });
                                theCollection.addTo(myMap);

                                theCollection.on('pm:edit', function(e) {

                                    var id_user = $('input[name=idUser]').val();
                                    var layer = e.layer;
                                    var shape_data_edit = layer.toGeoJSON();
                                    if (shape_data_edit) {
                                        $.ajax({
                                            url: '<?= BASE_URL . 'process/edit_geojson.php' ?>',
                                            data: {
                                                geojson_edit: shape_data_edit,
                                                id_user: id_user
                                            },
                                            type: 'post',
                                            dataType: 'json',
                                            success: function(data) {
                                                if (data === 'ok') {

                                                    // setTimeOut
                                                    // setTimeout(function() {
                                                    // $(".modal-limit-area").fadeOut(200);
                                                    // limit_area_message.text('');
                                                    // $('.success').remove();
                                                    //     alert('محدوده با موفقیت ویرایش شد');
                                                    // }, 500);
                                                }
                                            },
                                            error: function(xhr, ajaxoptions, throwmerror) {
                                                console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                                            }
                                        });
                                    }

                                });

                            });
                        } else {
                            $('.check-limit').hide();
                        }

                    },
                    error: function(xhr, ajaxoptions, throwmerror) {
                        console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                    }
                });
            }

            setInterval(function() {


                var getlat = $('.lat').text();
                var getlng = $('.lng').text();
                var getlatlng = getlat + ',' + getlng;
                var getlatlng_array = getlatlng.split(',');

                //check getlat and getlng inside geometry in myMap
                var inside = false;
                myMap.eachLayer(function(layer) {
                    if (layer instanceof L.Polygon) {
                        inside = inside || layer.getBounds().contains([getlatlng_array]);
                    }
                });

                // get polygon in myMap

                var polygon_in_myMap = null;
                myMap.eachLayer(function(layer) {
                    if (layer instanceof L.Polygon) {
                        polygon_in_myMap = layer;
                    }
                });
                if (polygon_in_myMap) {
                    var id_user = $('input[name=idUser]').val();
                    var flag_inside_outside = '';
                    if (inside) {
                        if ($('#status-limit-area').is(':checked')) {
                            flag_inside_outside = 1;
                        }
                    } else {
                        if ($('#status-limit-area').is(':checked')) {
                            flag_inside_outside = 0;
                        }
                    }

                    if (flag_inside_outside != '') {
                        $.ajax({
                            url: '<?= BASE_URL . 'process/set_flag_inside_outside.php' ?>',
                            data: {
                                id_user: id_user,
                                flag_inside_outside: flag_inside_outside
                            },
                            type: 'post',
                            dataType: 'html',
                            success: function(data) {

                            },
                            error: function(xhr, ajaxoptions, throwmerror) {
                                console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                            }
                        });
                    }


                    //var shape = polygon_in_myMap.toGeoJSON();
                    //get message in limitarea database
                    /*$.ajax({
                        url: '<?= BASE_URL . 'process/get_message.php' ?>',
                        data: {
                            id_user: id_user
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(data) {
                            //$('.message_show').html('');
                            if (data) {
                                
                                // if (inside) {
                                //     if ($('#show-limit-inside').is(':checked')) {
                                //         $('.message_show').html('<p class="success">' + data.limit_area_message_inside + '</p>');
                                //     }

                                // } else {
                                //     if ($('#show-limit-outside').is(':checked')) {
                                //         $('.message_show').html('<p class="error" style="float: none;">' + data.limit_area_message_outside + '</p>');
                                //     }
                                // }
                            }

                        },
                        error: function(xhr, ajaxoptions, throwmerror) {
                            console.log(throwmerror + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);

                        }
                    });*/

                }

            }, 5000);






        });
    </script>

</body>



</html>