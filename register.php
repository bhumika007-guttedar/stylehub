<?php

$active = "Register";
include("db.php");
include("functions.php");
include('header.php');
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="Index.php"><i class="fa fa-home"></i> Home</a>
                    <span>Register</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Form Section Begin -->

<!-- Register Section Begin -->
<div class="register-login-section spad">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="register-form">
                    <h2>Register</h2>
                    <form action="register.php" method="post" id="logform">
                        <div class="row">
                            <div class="group-input col-md-6">
                                <label for="username">Name</label>
                                <input type="text" id="username" name="name" required>
                                <div id="nameerr" style="margin:20px 0"></div>

                            </div>
                            <div class="group-input col-md-6">
                                <label for="con">Contact *</label>
                                <div style="display:flex;gap:8px;align-items:center">
                                    <select id="ccode" name="ccode" style="height:38px;border-radius:6px;padding:6px">
                                        <option value="+91" selected>+91 (India)</option>
                                        <option value="+44">+44 (UK)</option>
                                        <option value="+86">+86 (China)</option>
                                        <option value="+1">+1 (US)</option>
                                        <option value="+61">+61 (Australia)</option>
                                    </select>
                                    <input type="text" id="con" name="contact" placeholder="10 digit mobile" required style="flex:1">
                                </div>
                                <div id="conerr" style="margin:20px 0"></div>
                            </div>
                        </div>
                        <div class="group-input">
                            <label for="email">Email *</label>
                            <input type="text" id="eemail" name="cemail" required>
                            <div id="eerr" style="margin:20px 0"></div>
                        </div>
                        <div class="group-input">
                            <label for="pass">Password *</label>
                            <input type="password" id="pass" name="password" required>
                        </div>
                        <div class="group-input">
                            <label for="con-pass">Address *</label>
                            <input type="text" id="con-pass" name="address" required>
                        </div>
                        <button type="submit" class="site-btn register-btn" name="register">REGISTER</button>
                    </form>
                    <div class="switch-login">
                        <a href="login.php" class="or-login">Or Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Register Form Section End -->

<?php
include('footer.php');
?>

<script>
    $("#logform").submit(function(event) {
        var name = $('#username').val();
        var email = $('#eemail').val();
        var con = $('#con').val();



        var letters = /^[A-Za-z]+$/;
        var em = /\S+@\S+\.\S+/;
        var ccode = $('#ccode').val();
        var numbers;
        if (ccode == '+91') {
            numbers = /^[6-9][0-9]{9}$/; // India: 10 digits starting with 6-9
        } else if (ccode == '+44') {
            numbers = /^[0-9]{10,11}$/; // UK: 10-11 digits
        } else if (ccode == '+86') {
            numbers = /^[0-9]{11}$/; // China: 11 digits
        } else if (ccode == '+1') {
            numbers = /^[2-9][0-9]{9}$/; // US: 10 digits, basic rule
        } else if (ccode == '+61') {
            numbers = /^[0-9]{9}$/; // Australia: 9 digits (local)
        } else {
            numbers = /^[0-9]{6,15}$/; // fallback: 6-15 digits
        }


        if (!name.match(letters)) {
            $("#nameerr").html(
                "<span class='alert alert-danger'>" +
                "Enter Valid Name (Letters only)</span>");

            event.preventDefault();

        }

        if (!con.match(numbers)) {
            var hint = (ccode=='+91') ? 'Enter valid 10-digit Indian mobile' : 'Enter valid phone number';
            $("#conerr").html(
                "<span class='alert alert-danger'>" + hint + "</span>");

            event.preventDefault();
        }

        if (!email.match(em)) {
            $("#eerr").html(
                "<span class='alert alert-danger'>" +
                "Enter Valid Email</span>");
            event.preventDefault();
        }


    });
</script>

</body>

</html>

<?php

if (isset($_POST['register'])) {

    $c_name = $_POST['name'];
    $c_email = $_POST['cemail'];
    $c_address = $_POST['address'];
    $c_pass = $_POST['password'];
    $c_contact_raw = $_POST['contact'];
    $c_code = isset($_POST['ccode']) ? $_POST['ccode'] : '';
    $c_contact = trim($c_code . $c_contact_raw);
    $c_name = $_POST['name'];

    $c_ip = getRealIpUser();

    $_SESSION['customer_email'] = $c_email;
    $c_id = $_SESSION['customer_email'];

    $fileName = 'default.png';

    $insert_c = "Insert into customer (customer_name,customer_email,customer_pass,customer_address,customer_contact,customer_image,customer_ip)
            values('$c_name','$c_email','$c_pass','$c_address','$c_contact','$fileName','$c_ip')";

    $run_insert = mysqli_query($con, $insert_c);


    $sel_cart = "select * from cart where c_id = '$c_id'";

    $run_sel_cart = mysqli_query($con, $sel_cart);

    $check_cart = mysqli_num_rows($run_sel_cart);


    if ($check_cart > 0) {

        $_SESSION['customer_email'] = $c_email;

        echo "<script>alert('Account registered. You are Logged In')</script>";
        echo "<script>window.open('check-out.php','_self')</script>";
    } else {

        $_SESSION['customer_email'] = $c_email;

        echo "<script>alert('Account registered. You are Logged In')</script>";
        echo "<script>window.open('index.php','_self')</script>";
    }
}

?>