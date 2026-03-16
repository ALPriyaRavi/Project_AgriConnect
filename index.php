<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Page</title>
    <style>
        body{
            margin:0;
            font-family: Arial;
            background-color: white;
        }
        .nav_bar{
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color:royalblue;
            padding:15px 40px;
        }
        #menu{
            display: flex;
            justify-content: right;
        }
        .nav_bar h2{
            color: white; 
            margin: 0;           
        }
        .nav_bar a{
            color: white;
            text-decoration: none;
            margin-left: 20px;
            /* font-weight: bold; */
            font-size:large;
        }
        .nav_bar a:hover{
            color: rgb(255, 136, 0);
        }
        /* .dropdown{
            position:relative;
            display:inline-block;
            
        }
        .dropbtn{
           
            background:none;
            border:none;
            color:white;
            font-size:larger;
            cursor:pointer;
        }
        .dropdown_content{
            display:none;
            position:absolute;
            background-color:rgb(238, 250, 248);            
            min-width:160px;
            box-shadow:0px 4px 10px rgba(0,0,0,0.2);
        }
        .dropdown_content a{
            color:black;
            padding:10px;
            display:block;
            text-decoration:none;
        }
        .dropdown_content a:hover{
            background:#f2f2f2;
        }        
        .dropdown:hover .dropdown_content{
            display:block;
        } */

        .hero{
            text-align: right;
            padding: 80px 20px;
            background-image: url("e-commerce-in-agriculture-1024x547.png");
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            
        }
        .hero h1{
            color: rgb(255, 136, 0);
            font-size: xx-large;
        }
        .hero p{
            font-size: 20px;
            margin-top: 15px;

        }
        .btn{
            background-color: royalblue;
            padding: 10px;
            text-decoration: none;
            border:none;
            border-radius: 5px;
            color:white;
            font-size:larger;
            cursor:pointer;
        }
        .btn:hover{
            background-color: darkblue;
        }
        .features{
            display:flex;
            justify-content:center;
            gap:30px;
            padding:50px;
            
        }

        .card{
            width:250px;
            background-color: white;
            padding:25px;
            border-radius:10px;
            box-shadow:0px 2px 10px rgba(0,0,0,0.5);
            text-align:center;
        }

        .card h3{
            color:royalblue;
        }
        .footer{
            margin-top: auto;
            text-align:center;
            padding:20px;
            background-color: royalblue;
            color:white;
        }

    </style>
</head>
<body>
    <div class="nav_bar">
        <h2>AgriConnect</h2>
        <div id="menu">        
            <!-- <div class="dropdown">
                <button class="dropbtn">Login</button>
                <div class = "dropdown_content">
                    <a href="admin_login.php">Admin</a>
                    <a href="login.php">User</a>                    
                </div>
            </div> -->
            <a href="login.php">Login</a>
            <a href="register.php">Register</a> 
        </div>       
    </div>
    <!-- HERO -->
    <div class="hero">
    <h1>Smart Farmer Marketplace</h1>
    <!-- <p>
    AgriConnect helps farmers sell crops directly to buyers  
    without middlemen and get better profits.
    </p> -->
    <a class="btn" href="register.php">Get Started</a>
    </div>

    <div class="features">
        <div class="card">
        <h3>Sell Crops</h3>
        <p>Farmers can list crops and connect with buyers easily.</p>
        </div>

        <div class="card">
        <h3>Find Buyers</h3>
        <p>Buyers can search and request crops directly from farmers.</p>
        </div>

        <div class="card">
        <h3>Fair Price</h3>
        <p>Direct marketplace reduces middlemen and improves profits.</p>
        </div>
    </div>
    <div class="footer">    
        © 2026 AgriConnect Platform <br>
        Contact Us : agriconnect@gmail.com<br>
        Mobile Number : 04563 - 654 321
    </div>
</body>
</html>