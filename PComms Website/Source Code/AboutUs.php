<!DOCTYPE html>
<html>
    <head>
        <title>About Us</title>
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

            .AboutContent{
                display: flex;
                border: 3px solid black;
                border-radius: 30px;
                width: 1050px;
                height: 231px;
                margin:auto;
            }

            .AboutImg{
                border: 3px solid black;
                border-radius: 25px;
                width: 316px;
                height: 229px;
            }

            
            .AboutImg2{
                display: flex;
                border: 3px solid black;
                border-radius: 25px;
                width: 316px;
                height: 229px;
            }

            .AboutBanner{
                font-family: monospace;
                padding: 10px 20px;
                font-size: 19px;
                letter-spacing: 2px;
                text-align:left;
            }
            
            .AboutDescription2{
                letter-spacing: 0px;
            }

            .AboutContent2{
                display: flex;
                border: 3px solid black;
                border-radius: 30px;
                width: 1050px;
                height: 231px;
                margin:auto;
            }


            .AboutBanner2{
                font-family: monospace;
                padding: 10px 20px;
                font-size: 28px;
                letter-spacing: 2px;
                text-align:left;
            }

            .banner1{
                font-family: monospace;
                font-size: 30px;
                line-height: 55px;
                margin: auto;
                background-color: #45657b;
                width: 1050px;
                height: 50px;
                border-bottom: 5px solid #ffbd59;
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
    <br><br><br>

    <div class="banner1">
        <p><font style="color: white;">ABOUT US</font></p>
    </div>
    <br>

    <div class="AboutContent">
        <div class="AboutBanner">
            <p class="AboutDescription">&nbsp;&nbsp;&nbsp;&nbsp;Pigeon's Communications also known as PComms, is a B2C e-commerce that focuses on 
                creating an interactive community that encourages user activity.</p>
                <br>
            <p class="AboutDescription">&nbsp;&nbsp;&nbsp;&nbsp;PComms's core features are mainly inspired by Carousell and Shopee, but with added spices 
                onto it such as community interactive function like “Community tab” and “Video tab”. In short, Pcomms is an 
                e-commerce that has community interactive features.</p>
        </div>
        <img src="../Resources/aboutus.jpg" class="AboutImg">
    </div>

    
    
    <br><br><br><br><br><br><br>

    <div class="banner1">
        <p><font style="color: white;">OUR GOALS</font></p>
    </div>
    <br>

    <div class="AboutContent2">
        <img src="../Resources/business2-planning-concept-with-dartboard-wooden-cubes-wooden-table-side-view_176474-9367.avif.jpg" class="AboutImg2">
        <div class="AboutBanner2">
            <p class="AboutDescription2">&nbsp;&nbsp;&nbsp;&nbsp;The main goal of “PComms” is to bring forth the idea of creating and nurturing a community for 
                e-commerce as having communities that focus on specific topic in an e-commerce has many benefits for both users and 
                businesses, as for further prove it will be shown at the end of this proposal.</p>
        </div>
    </div>

    <br><br><br><br><br><br><br>

    

    </body>
</html>