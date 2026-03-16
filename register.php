<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: lightskyblue;
            margin: 0;
            padding: 0;
        }
        .container{
            width: 500px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px;           
        }
        h2{
            text-align: center;
            margin-bottom: 20px;
            color: black;
        }
        label{
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background-color: darkolivegreen ;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: darkgreen;
        }
         .hidden {
            display: none;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            color:dodgerblue;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>
        <form id="form_val" method="POST" action="">
            <label for="name">Full Name</label>
            <input type="text" name="user_name" id="user_name" required>
            <label for="district">District</label>
            <input type="text" name="district" id="district">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" required>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
            <label for="role">Register as</label>
            <select name="role" id="role" onchange="toggleFields()" required>
                <option value=""disabled selected>Select</option>           
                <option value="farmer">Farmer</option>
                <option value="buyer">Buyer</option>                
            </select>

            <!--Farmer fields -->
            <div id="farmer_field" class="hidden">
                <label for="village">Village</label>
                <input type="text" name="village" id="village">                
            </div>

            <!--Buyer fields -->
            <div id="buyer_field" class="hidden">
                <label for="company_name">Company Name</label>
                <input type="text" name="company_name" id="company_name">                
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
    <script>
        function toggleFields(){
            const role= document.getElementById("role").value;
            const farmerField = document.getElementById("farmer_field");
            const buyerField = document.getElementById("buyer_field");

            farmerField.classList.add("hidden");
            buyerField.classList.add("hidden");
            if(role==="farmer"){
                farmerField.classList.remove("hidden");
            }
            else if(role==="buyer"){
                buyerField.classList.remove("hidden");
            }
        }
            
        document.getElementById("form_val").addEventListener("submit",function(e){
            e.preventDefault();

            let password = document.getElementById("password").value;
            let confirmPassword = document.getElementById("confirm_password").value;

            if (password !== confirmPassword) {
                alert("Passwords do not match");
                return;
            }

            let eform=document.getElementById("form_val");
            let formdata= new FormData(eform);
            
            fetch("reg_form_file_put_data.php",{
                method:"POST",
                body :formdata   
            })
            .then(res=>res.text())
            .then(data=> console.log(data))
        });
    </script>
    
</body>
</html>