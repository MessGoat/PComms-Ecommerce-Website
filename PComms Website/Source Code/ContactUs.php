<!DOCTYPE html>
<html>
    <head>
        <title>Contact Us</title>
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

            .banner1{
                font-family: monospace;
                font-size: 30px;
                line-height: 55px;
                margin: auto;
                background-color: #45657b;
                width: 1100px;
                height: 50px;
                border-bottom: 5px solid #ffbd59;
            }

            .ContactUsTable{
                margin: auto;
                font-family: monospace;
            }

            .phone,.email,.social{
                width: 250px;
                max-width: 250px;
                height: 250px;
            }

            .phonetd,.emailtd,.socialtd{
                padding: 60px;
            }
            
            .phonep,.emailp,.socialp{
                font-size: 35px;
                text-decoration: underline;
                font-weight: bold;
            }

            .phonetd2,.emailtd2,.socialtd2{
                letter-spacing: 2px;
                font-size: 20px;
            }

            li a:link,li a:visited,.emailtd2 a:link,.emailtd2 a:visited{
                color: #45657b;
                text-decoration: none;
            }

            li a:hover,.emailtd2 a:hover{
                color: #ffbd59;
            }

            li a:active,.emailtd2 a:active{
                color: #740c03;
            }

            li{
                text-align: left;
                margin-left: 100px;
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

    <caption>
        <div class="banner1">
            <p><font style="color: white;">CONTACT US</font></p>
        </div>
    </caption>
    <table class="ContactUsTable">
        <tr>
            <td class="phonetd"><img src="../Resources/phone.png" class="phone"><br><br><p class="phonep">PhoneNo:</p></td>
            <td class="emailtd"><a href="mailto:PComms@gmail.com" title="Email Us"><img src="../Resources/email.png" class="email"></a><br><br><p class="emailp">Email:</p></td>
            <td class="socialtd"><img src="../Resources/social media.png" class="social" usemap="#socialmedia"><br><br><p class="socialp">Social Media:</p></td>
            <map name="socialmedia">
                <area shape="square" coords="43,7,142,98" alt="Facebook" href="https://www.facebook.com/" title="Facebook">
                <area shape="square" coords="141,106,242,202" alt="Instagram" href="https://www.instagram.com/" title="Instagram">
                <area shape="square" coords="118,132,11,240" alt="X" href="#" title="X">
            </map>
        </tr>

        <tr>
            <td class="phonetd2">+6012-1231234</td>
            <td class="emailtd2"><a href="mailto:PComms@gmail.com">PComms@gmail.com</a></td>
            <td class="socialtd2">
                <li><a href="https://www.facebook.com/">Facebook</a></li>
                <li><a href="https://www.instagram.com/">Instagram</a></li>
                <li><a href="#">X</a></li>
            </td>
        </tr>
    </table>

    <br><br><br><br><br><br><br>
    </body>
</html>
