process.php:=> line no:->157 approx
//////////////////////////////////// check for 90 days ///////////////////
// var_dump($data);die;
$today = new DateTime();
$passwordChangeDate = new DateTime($data['values']['password_change']);
$diff = $today->diff($passwordChangeDate)->days;

$data['password_change_force'] = false;
$data['password_change_alert'] = false;
// echo $diff; die;
if ($diff >= 90) {
    $data['password_change_force'] = true;
} elseif ($diff >= 80) {
    $data['password_change_alert'] = true;
}
////////////////////////////////////////

index.php=> 
line no:->730
/////////////// new code//////////////////
if(data.password_change_force == true){
    event.preventDefault();
    var dataURL = 'password_resend_otp';
        $('.modal-body').load(dataURL, function() {
            $('#myModal12').modal('show');
        });
}
/////////////////////////////////////////// 

line no:->750
///////////////////////new code/////////////////////
if(data.password_change_force == true){
    event.preventDefault();
    var dataURL = 'password_resend_otp';
        $('.modal-body').load(dataURL, function() {
            $('#myModal12').modal('show');
        });
}else{
    var dataURL = 'getContent.php';
    $('.modal-body').load(dataURL, function() {
        $('#myModal12').modal('show');
    });
}
///////////////////////////////////////////////////


new file:->
password_resend_otp.php


getContent.php
////////////////////////////html part/////////////////////

<?php if (isset($_SESSION['chitha_data']) && (!empty($_SESSION['credentials']['dharitree']))) : ?>
    <?php if ((!in_array($_SESSION['user_desig_code'], ['DDA','ADA','DEO','CDA']))) : ?>
        <!-- Chithaentry -->
        <div class="col-lg-4" id="chithaEntry_barak">
            <div class="service-block-container test">
            <div class="service-block">
                <div class="service-underlay">
                    <span class="service-name">
                        Chitha Entry
                    </span>
                    <a class="cta" href=""></a>
                </div>
                <span class="service-icon">
                    <em style="color: #929235;" class="fa fa-3x fa-user-circle-o"></em>
                </span>
                <span class="service-desc hide">
                    Chitha Entry(Barak)
                </span>
            </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

/////////////////////////javascript part///////////////////
$('#chithaEntry').click(function() {
      // authenticate_user();
      $.ajax({
         url: 'https://'+'<?=CHITHA_ENTRY_HOST?>' +'/index.php/ApiController/addLoginLog',
         method: "POST",
         data: {
            api_key: "chitha_application",
            dist_code: '<?= $_SESSION['credentials']['dist_code'] ?>',
            username: '<?= $user ?>'
         },
         async: true,
         dataType: 'json',
         success: function(data) {
            if (data.responseCode) {
               var chitha_data = '<?= isset($_SESSION['chitha_data'])?$_SESSION['chitha_data']:false ?>';
               if(chitha_data){
		  var barakcodes = ['23'];
		  //var barakcodes = ['21','22','23'];
                  var dist_code  = '<?= $_SESSION['credentials']['dist_code'] ?>';
                  if(barakcodes.includes(dist_code))
                  {
                     alert("ERROR: Not authorised");
                     // window.location = 'https://'+'<?=CHITHA_ENTRY_HOST?>'+'/chithaentry_barak/index.php/Login/singleSignRedirect?id=' + data.id + '&district=<?= $_SESSION['credentials']['dist_code'] ?>&'+ chitha_data;
                  }else{
                     window.location = 'https://'+'<?=CHITHA_ENTRY_HOST?>' +'/index.php/Login/singleSignRedirect?id=' + data.id + '&district=<?= $_SESSION['credentials']['dist_code'] ?>&'+ chitha_data;
                  }

               }
            } else {
               alert("ERROR: Try Again");
            }
         }
      });
      return false;
   })
   $('#chithaEntry_barak').click(function() {
      // authenticate_user();
      $.ajax({
         url: 'https://'+'<?=CHITHA_ENTRY_HOST?>' +'/index.php/ApiController/addLoginLog',
         method: "POST",
         data: {
            api_key: "chitha_application",
            dist_code: '<?= $_SESSION['credentials']['dist_code'] ?>',
            username: '<?= $user ?>'
         },
         async: true,
         dataType: 'json',
         success: function(data) {
            if (data.responseCode) {
               var chitha_data = '<?= isset($_SESSION['chitha_data'])?$_SESSION['chitha_data']:false ?>';
               if(chitha_data){
		  var barakcodes = ['23'];
		  //var barakcodes = ['21','22','23'];
                  var dist_code  = '<?= $_SESSION['credentials']['dist_code'] ?>';
                  if(barakcodes.includes(dist_code))
                  {
                     window.location = 'https://'+'<?=CHITHA_ENTRY_HOST?>'+'/chithaentry_barak/index.php/Login/singleSignRedirect?id=' + data.id + '&district=<?= $_SESSION['credentials']['dist_code'] ?>&'+ chitha_data;
                  }else{
                     alert("ERROR: Not authorised");
                     // window.location = 'https://'+'<?=CHITHA_ENTRY_HOST?>' +'/index.php/Login/singleSignRedirect?id=' + data.id + '&district=<?= $_SESSION['credentials']['dist_code'] ?>&'+ chitha_data;
                  }

               }
            } else {
               alert("ERROR: Try Again");
            }
         }
      });
      return false;
   })