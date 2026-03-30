<?php
include 'views/header.php';
 if(isset($_SESSION['aid'])){
     
 }
?>
        <div class="input-form">
            <p class="title">Signup</p>
            <form action="models/register_account.php" method="POST">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder=" "> 
                
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder=" ">
                
                <label for="email">Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder=" ">
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder=" ">
                
                <label for="cpassword">Confirm Password</label>
                <input type="password" id="cpassword" name="cpassword" placeholder=" ">
                
                <input type="submit" value="Signup">
                <form class="login-box"><!-- comment -->
                    
                
            </form>
        </div>

<?php include 'views/footer.php'; ?>
