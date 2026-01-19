<?php

session_start();

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Transaction Completed</title>
    </head>

    <body>
        <style>
            *{
                margin: 0;
                padding: 0;
            }

            body{
                background-color: #e0e0e0;
                text-align: center;
            }

            .wrapper{
                width: 90%;
                margin: 0 auto;
            }

            header{
                width: 100%;
                height: 110px;
                background-color: #d54336;
                position: fixed;
                z-index: 1;
            }

            .logo{
                margin-top: 10px;
                float: left;
                width: 5%;
            }

            .img{
                width: 110%;
            }

            .nav1{
                margin-left: 20px;
                float: left;
                line-height: 100px;
            }

            .nav1 a{
                text-decoration: none;
                font-family: monospace;
                letter-spacing: 2px;
                font-size: 35px;
                color: #740c03;
                padding: 40px;
            }

            .ShoppingCart,.SplitScreen,.Profile{
                margin-top: 20px;  
            }

            nav a:hover{
                background-color: #740c03;
                color: white;
                font-weight:bold;
            }

            .dropdown a:link,.dropdown a:visited,.dropdown-content a:link,.dropdown-content a:visited{
                font-size: 16px;
                font-family: monospace;
                right: 10px;
                bottom: 30px;
                background-color: white;
                color: #740c03;
                border:2px solid white;
                border-radius:20px; 
                text-align: center;
                padding: 10px 20px; 
                display: inline-block; 
                text-decoration: none;
            }

            .dropdown a:hover,.dropdown-content a:hover{
                font-family: monospace;
                background-color: #740c03;
                color: white;
                font-weight: bold;
            }   

            .dropdown a:active,.dropdown-content a:active{
                background-color: white;
                color: #740c03;
            }

            .dropdown{
                position: relative;
                display: inline-block;
            }

            .dropdown-content{
                right: 35px;
                top: 15px;
                display: none;
                position: absolute;
                font-size: 16px;
            }

            .dropdown:hover .dropdown-content{
                display: block;
            }

            .profile{
                font-family: monospace;
                font-size: 16px;
                display:inline; 
            }

            .profile-content a:link,.profile-content a:visited{
                font-size: 16px;
                font-family: monospace;
                background-color: white;
                color: #740c03;
                border:2px solid white;
                border-radius:20px; 
                text-align: center;
                padding: 10px 20px; 
                text-decoration: none;
                display:block;
            }

            .profile-content a:hover{
                font-family: monospace;
                background-color: #740c03;
                color: white;
                font-weight: bold;
            }

            .profile-content a:active{
                background-color: white;
                color: #740c03;
            }

            .profile-content{
                right: 48px;
                position: absolute;
                font-size: 16px;
                display: none;
                top: 90px;
            }

            .profile-content a{
                margin: 3px;
            }

            .profile:hover .profile-content{
                display: block;
            }

            .imgContact{
                width: 40px;
                border: 3px solid white;
                border-radius: 50px;
                background-color: white;
            }

            .ContactUsWord a{
                font-family: monospace;
                font-weight: bold;
                text-decoration: none;
                font-size: 18px;
                line-height:45px;
                color: white;
                padding: 8px;
            }

            .ContactUsWord a:hover{
                color: #45657b;
            }

            .ContactUs{
                display: flex;
                position: fixed;
                margin-top: 600px;
                margin-left: 40px;
                border: 1px solid #00C9D8;
                border-radius: 50px;
                width: 170px;
                height: 45px;
                background-color: #00C9D8;
            }

            #top1{
                font-family: monospace;
                font-size: 30px;
                line-height: 55px;
                margin:auto;
                background-color: #740c03;
                width: 1100px;
                height: 50px;
                border-bottom: 5px solid #ffbd59;
            }

            .ProductBanner{
                font-family: monospace;
                padding: 5px 40px;
                font-size: 25px;
                letter-spacing: 2px;
                text-align: left;
            }

            .Product1{
                display: flex;
                border-bottom: 3px solid black;
                width: 1000px;
                margin: auto;
                padding: 50px;
            }

            .Productimg1{
                border: 3px solid black;
                border-radius: 25px;
                width: 250px;
                max-width: 250px;
                height: 250px;
            }

            .ProductDetail1{
                letter-spacing: 0px;
                font-weight: normal;
                font-size: 20px;
                line-height: 15px;
            }

            .ProductDetail2{
                letter-spacing: 0px;
                font-size: 20px;
            }

            .ShopName{
                font-size: 40px;
                text-decoration: underline;
            }

            .ProductName{
                font-size: 30px;
            }

            address{
                font-size: 15px;
                padding: 5px;
            }

            h3{
                padding: 5px;
            }

            h1 a:link,h1 a:visited{
                color: black;
                font-size: 40px;
            }

            h1 a:hover{
                color: #45657b;
            }

            h1 a:active{
                color: #ffbd59;
            }

            .information{
                text-align: left;
                margin-left: 250px;
                font-family: monospace;
                font-size: 18px;
                width: 550px;
                border-bottom: 3px solid black;
                padding: 5px;
            }

            .information h3{
                font-weight: normal;
            }

            .information h1{
                padding: 5px;
                text-decoration: underline;
            }

            .total{
                font-family: monospace;
                font-size: 20px;
                float: right;
                margin-right: 100px;
            }

            .td1{
                text-align: left;
            }

            .td2{
                text-align: left;
                border-bottom: 3px solid black;
            }

            td{
                padding: 2px;
            }

            .MYSHOP{
                margin-top:150px;
                margin-left:220px;
            }

            .btn{
                padding: 10px 30px;
                border-radius: 30px;
                font-family: monospace;
                border: 2px solid black;
                cursor: pointer;
                font-size: 15px;
                background-color: white;
                text-decoration: none;
                color: #740c03;
            }

            p a:hover{
                background-color: #740c03;
                color: white;
                font-weight: bold;
                border-color: white;
            }

        </style>

<header>
    <div class="wrapper">
        <div class="logo">
            <a href="Home.php"><img src="../Resources/Web Application.png" class="img"></a>
        </div>

        <nav class="nav1">
            <a href="Shop.php">Shop</a>
            <a href="Community.php">Community</a>
            <a href="Video.php">Video</a>
            <a href="AboutUs.php">About Us</a>
        </nav>
            <div class="dropdown"><a href="Home.php" class="dropdown">ENGLISH &#11167;</a>
                <div class="dropdown-content">
                    <a href="Home(bm).php">MALAY</a>
                </div>
            </div>

            <a href="ShoppingCart.php"><img src="../Resources/kisspng-computer-icons-shopping-cart-shopping-cart-decoration-5ae1d7b85ac7e8.6820508115247502643719.png" width="5%" height="5%" class="ShoppingCart"></a>
            &nbsp;
            <a href="SplitScreen.php"><img src="../Resources/split-screen.png" width="5%" height="5%" class="SplitScreen"></a>
            &nbsp;&nbsp;
            <div class="profile"><img src="../Resources/computer-icons-user-profile-circle-abstract-449b748c464eba566641217282fff3a1.png" width="5%" height="5%">
                <div class="profile-content">
                    <a href="Profile.php">VIEW PROFILE</a>
                </div>
            </div>
    </div>
</header>

<div class="ContactUs">
    <a href="ContactUs.php"><img src="../Resources/contact.png" class="imgContact"></a>
    <div class="ContactUsWord">
        <a href="ContactUs.php">CONTACT US</a>
    </div>
</div>

    <br><br><br><br><br><br><br>

    <caption id="top">
        <div id="top1">
            <p><font style="color: white;">THANK YOU!</font></p>
        </div>
    </caption>

    <?php foreach($_SESSION['cart'] as $key => $value) {?>
    <div class="Product1">
        <img src="../Resources/<?php ECHO $value['product_image'];?>" class="Productimg1">
        <div class="ProductBanner">
            <h3 class="ProductName"><?php ECHO $value['product_name'];?></h3> 
            <h3 class="ProductDetail1"><?php ECHO $value['product_id'];?></h3> 
            <h3 class="ProductDetail1">Qty: <?php ECHO $value['product_quantity'];?></h3> 
            <h3 class="ProductDetail1">Price: RM<?php ECHO number_format($value['product_price'],2);?></h3> 
            <h3 class="ProductDetail1">Total Price: RM<?php ECHO number_format($value['product_quantity'] * $value['product_price'],2);?></h3> 
        </div>
    </div>
    <?php }?>

    <br>
    <div class="information">
        <h1>Information</h1>
        <table>
            <tr>
                <td class="td1"><b>OrderID</b></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;:<?php ECHO $_SESSION['order_id'];?></td>
            </tr>

            <tr>
                <td class="td1"><b>OrderDate</b></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;:<?php ECHO $_SESSION['order_date'];?></td>
            </tr>
        </table>
        <br>
    </div>
        
    <br>

    <div class="total">
        <table class="total">
            <tr>
                <td class="td1">Subtotal</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;:RM<?php ECHO number_format($_SESSION['total'],2);?></td>
            </tr>

            <tr>
                <td class="td1">Tax</td>
                <td>&nbsp;&nbsp;&nbsp;:RM<?php ECHO number_format($_SESSION['total'] * 0.06, 2); ?></td> <!--number_format only show to decimal number-->
            </tr>

            <tr class="td2">
                <td class="td2">Delivery Fee</td>
                <td class="td2">&nbsp;&nbsp;&nbsp;&nbsp;:RM9.99</td>
            </tr>

            <tr>
                <td class="td1"><b>Total Amount Paid</b></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;:<font style="color: red;">RM<?php ECHO number_format($_SESSION['total'] * 1.06+9.99, 2); ?></font></td>
            </tr>
        </table>

        <div class="MYSHOP">
        <p><a href="Shop.php" class="btn">CONTINUE SHOPPING</a></p>
        </div>
    </div>

    <br><br><br><br><br><br><br>
    <br><br><br><br><br><br><br>

    <script type="text/javascript">
        alert("You have spend a Total of : RM<?php ECHO number_format($_SESSION['total'] * 1.06+9.99, 2); ?>");
        alert("Thank You!");
    </script>
    </body>
</html>
