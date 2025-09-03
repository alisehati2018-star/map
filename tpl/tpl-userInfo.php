
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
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
        .buttonDelete{
          background: #ff3200;
          color: #fff;
          border: none;
          cursor: pointer;
          border-radius: 5px;
          box-shadow: -1px 3px 5px 1px #ddd;
        }
    </style>
</head>

<body>
    <div class="container">
                    <h1></h1>
        <header class="header-top">
            <input type="text" name="" class="id_user" value="09116281959">
            <button type="button" class="buttonDelete" name="button">Delete</button>
        </header>
        <div class="table">
            <table>
                <tr>
                    <th style="">id</th>
                    <th style="">شناسه دستگاه</th>
                    <th style="">lat</th>
                    <th style="">lng</th>
                    <th style="">سرعت</th>
                    <th style="">تاریخ و ساعت</th>
                </tr>
                <tbody class="import_data">

                </tbody>


            </table>
        </div>
    </div>



    <!-- <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script> -->
    <script src="../assets/js/jquery-3.4.1.min.js"></script>
    <!-- <script src="assets/js/main.js"></script> -->
    <script>
        $(document).ready(function() {

          let idUser = $('.id_user').val();


          $('.buttonDelete').click(function(){
            $.ajax({
                url: '../process/deleteAllLocation.php',
                method: 'POST',
                data: {
                    idUser: idUser
                },
                // dataType:'json',
                success: function(response) {
                  console.log(response);
                  location.reload();


                }
            });
          })

    setInterval(getData,100);
    function getData(){

          $.ajax({
              url: '../process/showAllLocation.php',
              method: 'POST',
              data: {
                  idUser: idUser
              },
              dataType:'json',
              success: function(response) {
                // console.log(response[0].id_user);

                 // $.each(response, function(key, value) {
                 //   $('.import_data').html('<td>'+value.id+ '</td> <td>'+value.id_user+ ' </td> <td>id_user</td> <td>carType </td> <td>carPlate </td> <td>phoneNumber</td>');
                 //
                 //      // console.log(value.id_user);
                 //
                 // });
                 let source = $('.import_data');
                source.empty();
                $.each(response,function(i,value){
                    source.append('<tr><td>'+value.id+ '</td> <td>'+value.id_user+ ' </td> <td>'+value.lat+ '</td> <td>'+value.lng+ ' </td> <td>'+value.speed+ ' </td> <td>'+value.created_at+ '</td></tr>');
                });

              }
          });
}

        });
    </script>
</body>

</html>
