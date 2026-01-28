<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condition</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="parent2">
        <div  id="right" >
            <div id="rr" > 
               
              
            </div>
              <div id="rr2" ></div>
        </div>
      
     
    <form method="post">
        <?php

        include('submit.php');
        error_reporting(E_ALL);
        if(isset($_REQUEST["submit"])){
            $fullname=trim(addslashes($_REQUEST["fullname"]));
            $dob=$_REQUEST["dob"];
            $today=date('Y-m-d');
            $age=$today-$dob;
            $gender=$_REQUEST["gender"];
            $email=$_REQUEST["email"];
            $number=$_REQUEST["number"];
            $address=$_REQUEST["address"];
            $state=$_REQUEST["state"];


          
        

            $sqli="INSERT INTO conferences (fullname, dob, gender, phone, email, `address`, `state`) VALUES ('$fullname','$dob','$gender','$number','$email','$address','$state')";

            mysqli_query($conn, $sqli) or die(mysqli_error($conn));
            $nom=mysqli_insert_id($conn);
          $seat = mysqli_insert_id($conn); 
        $seat_formatted = str_pad($seat, 3, "0", STR_PAD_LEFT);



            if(mysqli_affected_rows($conn)!=1){
                $message="error inserting record into database";
            }

                   if($gender == "male"){
                $title = "Sir";
                 echo "<script>alert('Dear  $title $fullname, your register email is $email, your registered number is $number, you are $age years old, your address is $address ,$state state.your seat number is $seat_formatted')</script>";

            }
            else{
                $title = "Ma";
                 echo "<script>alert('Dear  $title $fullname, your email is $email, your registered number is $number, you are $age years old, your address is $address, $state state. your seat number is $seat_formatted')</script>";

            
        } 

    }              
        ?>
        
        <div id="left">
            <a href="index.php">
                <div  id="logo"  ></div> </a>
             <h1 id="bam" > A-Day Conference</h1>

<div id="login" >
  
    
        <fieldset>
            <legend> Register</legend> <br>
        <input type="text" name="fullname" placeholder="Enter your fullname here" required id="fullname"> <br> <br>
        <input type="date" name="dob" required id="dob"> <br> <br>
        <input type="radio"  name="gender" value="male" required id="gender"> Male
        <input type="radio"  name="gender" value="female" required id="gender2"> Female <br> <br>
        <input type="email" name="email" placeholder="enter your Email" id="email"> <br> <br>
        <input type="number" name="number" placeholder="enter your Number" id="number" required> <br> <br>
        <input type="text" name="address" placeholder="Address" id="address" required> <br> <br>

        <select name="state" id="state">
            <option value="">Select state</option>

            <?php
            $statelist= "Abia, Adamawa, Akwa Ibom, Anambra, Bauchi, Bayelsa, Benue, Borno, Cross River, Delta,Ebonyi ,Edo ,Ekiti ,Enugu, Gombe, Imo, Jigawa, Kaduna,Kano, Katsina, Kebbi, Kogi, Kwara, Lagos, Nasarawa, Niger, Ogun, Ondo, Osun, Oyo, Plateau, Rivers, Sokoto, Taraba, Yobe, Zamfara, Abuja";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

 

        <button type="submit" name="submit" onclick="return confirm('are you sure to submit this form?')" > Reserve a sit</button> 

        </fieldset>

    </form>

    </div>


    </div>


</div>

    
</body>
</html>