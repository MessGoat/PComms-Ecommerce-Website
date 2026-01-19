<!DOCTYPE html>
<html>
    <head>
        <title>Shop</title>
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

            .category{
                position: fixed;
                font-family: monospace;
                border: 3px solid black;
                border-radius: 30px;
                width: 250px;
                margin-left: 50px;
            }

            h1{
                font-size: 35px;
                text-decoration: underline;
            }

            li{
                font-size: 20px;
                padding: 2.5px;
            }

            table{
                margin: auto;
            }

            .Shopimg1{
                border: 3px solid black;
                border-radius: 25px;
                width: 250px;
                max-width: 250px;
                margin: 45px;
                height:250px;
            }
            
            .AllShop{
                display: inline-block;
                margin-left:300px;
                font-family: monospace;
            }

            #top1{
                font-family: monospace;
                font-size: 30px;
                line-height: 55px;
                margin-left: 362px;
                background-color: #45657b;
                width: 1100px;
                height: 50px;
                border-bottom: 5px solid #ffbd59;
            }

            .words{
                text-decoration: none;
            }

            li a:link,li a:visited{
                color: #45657b;
                text-decoration: none;
            }

            li a:hover{
                color: #740c03;
                font-weight: bold;
            }

            li a:active{
                color: #ffbd59;
            }

            .Shop a:link,.Shop a:visited{
                color: black;
                font-size: 40px;
            }

            .Shop a:hover{
                color: #45657b;
            }

            .Shop a:active{
                color: #ffbd59;
            }

            .description{
                font-size: 20px;
            }

            h1 a:link,h1 a:visited{
                color: #740c03;
            }

            h1 a:hover{
                color: #d54336;
            }
            
            h1 a:active{
                color: #ffbd59;
            }

            .btn{
                margin-left: 650px;
                margin-top: -10px;
                padding: 10px 20px;
                border-radius: 30px;
                font-family: monospace;
                border: 2px solid black;
                cursor: pointer;
                font-size: 15px;
                background-color: white;
                text-decoration: none;
                color: #740c03;
                position: fixed;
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

    <div class="category">
        <h1><a href="#top">Shop Name</a></h1>
        <br>
            <table>
                <tr>
                    <td>
                        <li><a href="#top1">A</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top1">C</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top2">E</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top3">G</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top3">I</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top4">K</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top5">M</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top5">O</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top6">Q</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top7">S</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top7">U</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top8">W</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><a href="#top9">Y</a>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                    </td>
                    
                    <td>
                        <li><a href="#top1">B</a></li>
                        <li><a href="#top2">D</a></li>
                        <li><a href="#top2">F</a></li>
                        <li><a href="#top3">H</a></li>
                        <li><a href="#top4">J</a></li>
                        <li><a href="#top4">L</a></li>
                        <li><a href="#top5">N</a></li>
                        <li><a href="#top6">P</a></li>
                        <li><a href="#top6">R</a></li>
                        <li><a href="#top7">T</a></li>
                        <li><a href="#top8">V</a></li>
                        <li><a href="#top8">X</a></li>
                        <li><a href="#top9">Z</a></li>
                    </td>
                </tr>
            </table>
            <br>
    </div>

    <caption id="top">
        <div id="top1">
            <p><font style="color: white;">SHOP</font></p>
        </div>
    </caption>
    <br><br>

    <div class="AllShop">
        <table>
            <tr>
                <td><a href="Accessories.php"><img src="../Resources/accessories.png" class="Shopimg1"></a></td>
                <td><a href="BabyStore.php"><img src="../Resources/baby.jpeg" class="Shopimg1"></a></td>
                <td><a href="Cookware.php"><img src="../Resources/cook.jpg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top2"><h1 class="Shop"><a href="Accessories.php">Accessories</a></h1></td>
                <td><h1 class="Shop"><a href="BabyStore.php">Baby Store</a></td>
                <td><h1 class="Shop"><a href="Cookware.php">Cookware</a></td>
            </tr>
        
            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top3"><h1 class="Shop"><a href="#">D</a></h1></td>
                <td><h1 class="Shop"><a href="#">E</a></h1></td>
                <td><h1 class="Shop"><a href="#">F</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top4"><h1 class="Shop"><a href="#">G</a></h1></td>
                <td><h1 class="Shop"><a href="#">H</a></h1></td>
                <td><h1 class="Shop"><a href="#">I</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top5"><h1 class="Shop"><a href="#">J</a></h1></td>
                <td><h1 class="Shop"><a href="#">K</a></h1></td>
                <td><h1 class="Shop"><a href="#">L</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top6"><h1 class="Shop"><a href="#">M</a></h1></td>
                <td><h1 class="Shop"><a href="#">N</a></h1></td>
                <td><h1 class="Shop"><a href="#">O</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top7"><h1 class="Shop"><a href="#">P</a></h1></td>
                <td><h1 class="Shop"><a href="#">Q</a></h1></td>
                <td><h1 class="Shop"><a href="#">R</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top8"><h1 class="Shop"><a href="#">S</a></h1></td>
                <td><h1 class="Shop"><a href="#">T</a></h1></td>
                <td><h1 class="Shop"><a href="#">U</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td id="top9"><h1 class="Shop"><a href="#">V</a></h1></td>
                <td><h1 class="Shop"><a href="#">W</a></h1></td>
                <td><h1 class="Shop"><a href="#">X</a></h1></td>
            </tr>

            <tr>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
                <td><br><br><br><br><br><br><a href="#"><img src="../Resources/not found.jpeg" class="Shopimg1"></a></td>
            </tr>

            <tr>
                <td><h1 class="Shop"><a href="#">Y</a></h1></td>
                <td><h1 class="Shop"><a href="#">Z</a></h1></td>
                <td><h1 class="Shop"><a href="#">Z</a></h1></td>
            </tr>
        </table>
    </div>

    <br><br><br><br><br><br><br>
    </body>
</html>
