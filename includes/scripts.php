<script src="assets/js/jquery.js"></script>
<script src="https://unpkg.com/lenis@1.3.15/dist/lenis.min.js"></script>
<script src="assets/js/custom.js"></script>

<div class="overlay"></div>
<div class="popupmain" id="popstatic">
    <a id="close1" class="closeico" href="javascript:;" title=""><i class="fa fa-times"></i></a>
    <div class="mmpopup">
        <div class="cust-row">
            <form action="" method="GET" class="banner-form">
                <h3>Schedule an Appointment</h3>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="field">
                            <input type="text" placeholder="Enter your name" name="popupname" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="field">
                            <input type="email" placeholder="Enter your email address" name="popupemail" required>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="field">
                            <input type="text" name="message" placeholder="Business name" required>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="newcountrycode contact-dd">
                            <span class="fg1"></span>
                            <?php include("includes/countryList.php") ?>
                            <input type="text" name="countrycode" class="countrycode" id="countrycode" readonly=""
                                value="+1">
                            <input type="text" name="phone" required class="phone-field">
                            <input type="hidden" name="leadsource" value="LP 2">
                            <input type="hidden" name="full_url" value="">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="field">
                            <textarea name="" id="" rows="5" placeholder="Message"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="submit">Avail Discount</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var full_url = window.location.href.split("#")[0];
$('#popupform').submit(function(e) {
    e.preventDefault();
    var code = $('#popupform').find('#popupcountrycode').val();
    $(this).find('.uptownloader').show();
    var name = $('#popupform input#name').val();
    var email = $('#popupform input#email').val();
    var phone = $('#popupform input#phoneNum2').val();
    var countrycode = code;
    var thepackage = $('#popupform input#popuppackage').val();
    var domain_url = 'https://www.superiorlogodesigns.com/';
    $.ajax({
        type: "POST",
        url: domain_url + 'crm/include/signup.php',
        data: {
            name: name,
            email: email,
            phone: phone,
            countrycode: countrycode,
            thepackage: thepackage,
            full_url: full_url
        },
        success: function(data) {
            $('#popupform').find('.uptownloader').hide();
            if (data == 'error') {
                $('.packageformsubmit').after(
                    '<div class="alreadyerror"> Something Went Wron Please Try Again.</div>'
                );
            } else if (data == 'exists') {
                $('.packageformsubmit').after(
                    '<div class="alreadyerror"> You are already a member. <a href="">Click Here</a> to sign in.</div>'
                );
            } else {
                window.location.replace(data);
            }
        }
    });
});
</script>
<script>
// setTimeout(function() {
//     $(".overlay").fadeIn();
//     $("#popstatic").fadeIn();
// }, 5000);
</script>