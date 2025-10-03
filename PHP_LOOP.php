<?php

// for loop, while loop, do while loop, for each loop
// for loop 
// $a = 100;
// for($a = 1; $a<20; $a++){
//   if($a%2 != 0){
//       echo $a;
//       echo "<br>";
//   }
// }

//  echo "<br>";
//   echo "<br>";

  $fruits = ["Apple","Pineapple","Water melon","Pear","Grape"];
  // for($a=0; $a<count($fruits);$a++)
  //   echo $fruits[$a];
  //    echo "<br>";
  

// While Loop
// $a = 1;
// $times = 40;
// while ($times > 5){
//     echo"<p style='color:blue;font-size:25px;text-align:center;'>TGIF $a</p>";
//     $a++;
//     $times-=5;
//  }
// echo "<br>";   echo "<br>";

//  $b = 0;
//  $names = ["matthew","Dayo","Moses","Lukman","Palmer","Felix"];
//  while(count($names) > 0){
//     echo $names[$b];
//       echo "<br>";
//     $b++;
//     if($names[$b] == "Palmer"){
//         break;
//     }
//  }

//    echo "<br>";   echo "<br>";
//  for($x = 0 ; $x < count($fruits);$x++){

//       echo "<br>";
//     if($fruits[$x] == "Pear"){
//         continue;
//     }
//     else{
//         echo $fruits[$x];
//     }
//  }

//   echo "<br>";  echo "<br>";
//  $number = 2;
//  do{
//     echo"The number is $number";
//       echo "<br>";  
//     $number +=1;
//  }
//  while($number < 1);

$countries = ["Nigeria","USA", "Canada","Germany","japan", "Mali" , "Cameroon", "Ghana"];
foreach($countries as $country){
    echo $country;
    echo "<br>";
}

 ?>

