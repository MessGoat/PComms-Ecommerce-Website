<!DOCTYPE html>
<html>
    <head>
        <title>Community</title>

        <style>
            /*Banner*/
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


            /*Content*/
            body{
                background-color: #e0e0e0;
            }

            .box{
                width: 1000px;
                padding: 10px;
                border: 3px solid;
                margin-top:100px;
                height: 575px;
                border-radius:30px;
                background-color: white;
            }

            .word{
                font-family: monospace;
                position:absolute;
                margin-top:5px;
                margin-left:180px;
            }

            .word2{
                font-family: monospace;
                position:absolute;
                margin-top:5px;
                margin-left:370px;
            }

            .title{
                font-family: monospace;
                font-size: 25px;
                position:absolute;
                margin-top:-30px;
                margin-left:-448px;
                font-weight: bold;
            }

            iframe{
                border:2px solid;
                border-radius: 30px;
                margin-top:-20px;
            }

            .input1{
                font-family: monospace;
                font-size:20px;
                border-radius:30px;
                border:2px solid;
                padding:5px;
                padding-left:20px;
                margin-left:15px;
            }

            .input1:focus{
                background-color:#45657b;
                color:white;
            }

            .input1:focus::placeholder{
                background-color:#45657b;
                color:white;
            }

            .btn1{
                background-color:white;
                border-radius: 20px;
                border:2px solid;
                padding:5px;
                font-size:20px;
                font-family: monospace;
                margin-right:570px;
                cursor:pointer;
            }

            .btn2{
                background-color:white;
                border-radius: 20px;
                border:2px solid;
                padding:10px;  
                font-size:20px;
                font-family: monospace;
                margin-left:-70px;
                position: absolute;
                cursor:pointer;
            }

            button a{
                text-decoration:none;
                color:black;
            }

            button:focus{
                background-color:#45657b;
                color:white;
            }

            .row{
                display:flex;
                border:2px solid;
                border-radius: 30px;
                height:40px;
                width:300px;
                margin-right:600px;
                font-family: monospace;
                font-size:15px;
            }

            .kun{
                width:40px;
                border-radius:30px;
            }

            .column2{
                padding:10px 20px;
            }


            /*Sticky*/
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
                margin-top: -105px;
                margin-left: 40px;
                border: 1px solid #00C9D8;
                border-radius: 50px;
                width: 170px;
                height: 45px;
                background-color: #00C9D8;
            }

            .bbtn{
                margin-left: 800px;
                margin-top: 25px;
                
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
                margin-left: 20px;
            }

            p a:hover{
                background-color: #740c03;
                color: white;
                font-weight: bold;
                border-color: white;
            }

            .description{
                font-family: monospace;
                font-size: 16px;
                position: absolute;
                margin-left:-448px;
            }
        </style>
    </head>

    <body>
        <!--Banner-->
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


        <br><br>

        <!--Content-->
        <center>
            <div class="box">

                <p1 class="word">Posted by: Muhamad WAHAHA</p1>&nbsp;&nbsp;&nbsp;&nbsp;
                <p1 class="word2">14/03/2024</p1>

                <br><br>

                <p1 class="title">Why choose Almarai Powder Milk?</p1>
                <br>
                <p1 class="description">Almarai Powder Milk the best choice to protect your Family.</p1>
                <br>
                <br><br><br>

                <iframe width="900px" height="400px" src="https://www.youtube.com/embed/QqCDKc6Q8AU?si=w07CDLBfr8Mejbh9" title="YouTube video player" 
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                <div class="bbtn">
                    <p><a href="Community.php" class="btn">BACK</a></p>
                </div>
            </div>

            <br><br>

            <!--Sticky-->
            <div class="ContactUs">
                <a href="ContactUs.php"><img src="../Resources/contact.png" class="imgContact"></a>
                <div class="ContactUsWord">
                    <a href="ContactUs.php">CONTACT US</a>
                </div>
            </div>
        </center>
    </body>
</html>