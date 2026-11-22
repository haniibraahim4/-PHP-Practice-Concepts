<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
//     //creating function 
//     function sum($num){

//     //creating local varibles
//         $num=$num+10;


//     }
    
//     $x=10;
//     sum($x);
//     echo $x . "<br>";

//     //creating global variable
//     $y=10;
//     function sum1(){
//         global $y;
//         $y=$y+10;
//     }
//     sum1();
//     echo $y;


//     //another example of local variable

//     function name(){
//     $name="hani";
//     echo $name ."<br>";

// }
// name();

//static variable example
function myTest() { 
static $x = 0;
echo $x++  ."<br>";

}
myTest();
myTest();  
myTest(); 



    
    
    
    
    
    
    
    
    ?>
</body>
</html>