  <?php
  //file_get_contents returns the contents of the file as a string or it returns false
   $petsJson= file_get_contents('pets.json');
   // var_dump($petsJson);die();
   //json_encode to turn an array into JSON
   //use json_decode that JSON string into a PHP array.
   $pets=json_decode($petsJson,true);
   //var_dump($pets);die();
   
  
   
  
   //$pet1='Luna';
   //$pet2='Max';
   //$pet3='Bella';
   
   
  // $pets = array($pet1,$pet2,$pet3,$pancake);
   //echo json_encode($pets);die();
   
   $pets = array_reverse($pets);
   
   $CleverWelcomeMessage= ('All the love, none of the Crap!');
   $pupCount=count($pets);
   
   ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Header Footer Page</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        /* Header */
        header {
            background-color: #333;
            color: white;
            padding: 15px 30px;
        }

        header h1 {
            margin: 0;
            display: inline-block;
        }

        nav {
            float: right;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Main content */
        main {
            padding: 50px;
            text-align: center;
            min-height: 60vh;
        }

        .btn {
            padding: 12px 25px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-secondary {
            background-color: #28a745;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        /* Footer */
        footer {
            background-color: #222;
            color: #ccc;
            text-align: center;
            padding: 15px;
        }
		 body {
            margin: 0;
            height: 100vh;
            font-family: Arial, sans-serif;

            /* Pet photo background */
            background-image: url("https://images.unsplash.com/photo-1548199973-03cce0bbc87b");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Overlay content */
        .overlay {
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* dark overlay */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .content {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 10px;
        }

        a {
            color: #ffd700;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
		 body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .dog-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .dog-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
            width: 300px;
            transition: transform 0.2s;
        }

        .dog-card:hover {
            transform: translateY(-5px);
        }

        .dog-name {
            font-size: 1.5em;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .dog-breed {
            font-size: 1.1em;
            color: #7f8c8d;
            margin-bottom: 15px;
        }

        .dog-description {
            color: #34495e;
            line-height: 1.5;
        }
		.img-rounded-corners {
    border-radius: 15px; /* Small curve on corners */
    width: 400px;         /* Adjust width as needed */
    height: auto;         /* Keeps original aspect ratio */
}
  
.breed-box {
    background-color: #17a2b8; /* info color */
    color: white;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 0.9em;
}
.dog-container {
    display: flex;
    flex-direction: column;  /* Stack the dog cards vertically */
    gap: 20px;               /* Space between cards */
    align-items: center;     /* Center cards horizontally */
}

.dog-card {
    background-color: #fff;
    border-radius: 12px;
    padding: 20px;
    width: 300px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

</style>
    
	
</head>
<body>
    <!-- Header -->
    <header>
        <h1>Welcome Pet Lovers</h1>
         <nav>
            <a href="https://www.petloverscentre.com/?srsltid=AfmBOooax9qb3qpDZnD2PKNy5xAYyXNTxDfgcETAYQ75ZeUthR-jzkWl">Home</a>
            <a href="https://corporate.petloverscentre.com/">About</a>
            <a href="https://customercare.petloverscentre.com/hc/en-us/articles/7004710787993-Contact-Us">Contact</a>
        </nav>
        <div style="clear: both;"></div>
    </header>
</head>

<div class="overlay">
    <div class="content">
	 
     
   <?php //$lowerMessage = strtolower($CleverWelcomeMessage);	
	//$UpperMessage = strtoupper($lowerMessage);
	//$pupCount=rand(50,100);?>
	
	
	<h1><?php  echo strtoupper(strtolower($CleverWelcomeMessage)); ?>
	
	      <?php // echo $UpperMessage; ?></h1>
	 <p>Love, care, and happiness for your pets</p>
	<p> Over <?php  echo $pupCount ?> Pet Friends </p>
	
    </div>
</div>

 <?php // var_dump($pets[1]['breed']);die();
  // $pets[]='Ketty Gaga';
  /* $pancake = array(
   'name'=>'Pancake',
   'age'=>'2 year',
   'weight'=>8,
   'bio'=>'Treats and Snoozin',
   'filename'=>'pancake.jpg'
   );
   $pancake['breed']= 'Bulldog';
   */
  ?>
      <div class="dog-container">
	  <div class="row">
	 
	<?php  foreach($pets as $cutePet){?>
	<?php  //var_dump($cutePet); ?>
	<div class='col-md-4 pet-list-item'>
	
	   <h2><?php echo $cutePet['name'];?></h2>
	   <img src="/project/<?php echo $cutePet['filename'];?>"/>
	   <blockquote class="pet-details">
       <span class="breed-box"><?php echo $cutePet['breed']; ?></span>	
	   <?php
	             if (!array_key_exists('age', $cutePet) || $cutePet['age'] == '') {
                  echo 'Unknown';
				 }
				 elseif ($cutePet['age'] == 'hidden') {
                 echo '(contact owner for age)';
                   }else{
					   echo $cutePet['age'];
				   }?>
				 
       <?php /*if(array_key_exists('age',$cutePet)&&($cutePet['age'] != '')) {
		  if($cutePet['age'] =='hidden') {
			  echo '(contact with owner page)';
		  }
		  
	   echo $cutePet['age'];
	   
	   } else {
		   
        echo 'Unknown age';
    }  */?>
        	   
       
	   <?php echo $cutePet['weight']; ?> lbs
	   </blockquote>
	   
	   
	  
	   <p><?php echo $cutePet['bio'];?>
	   <?php }?>
	   </p><h1>Dog Gallery</h1>
	   </div>
	
	<?php
         foreach($pets as $cutePet){
			echo '<div class="dog-card">';
			echo '<h2>';
			echo $cutePet['name'];
			echo '</php>';
			echo '<p>Luna is an energetic Husky who loves running in the snow and playing with
			her family.She has striking blue eyes and a friendly, 
			playful personality.</p>';
			echo '</div>';
		}              
	  ?>
       
    <!-- Footer -->
   


</body>
</html>
