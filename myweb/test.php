<?php
// Tính độ dài chuỗi
echo strlen("Hello PHP"); 
echo "<br>";

// Đếm số từ trong chuỗi
echo str_word_count("I love PHP"); 
echo "<br>";

// Tìm vị trí từ "love" trong chuỗi
echo strpos("I love PHP", "love"); 
echo "<br>";

// Thay thế chuỗi
$x = "I love C#";
$x = str_replace("C#", "PHP", $x);
echo $x;
?>




<?php
class Cars{
	function myClassName () {
     return __CLASS__;
	}
    function myDir () {
     return __DIR__;
	}
    function myFile(){
     return __FILE__;
	}
    function myFunctionName () {
     return __FUNCTION__ ;
	}
}

$obj = new Cars ();
echo $obj -> myClassName(). "<br>";
echo $obj -> myDir(). "<br>";
echo $obj -> myFile(). "<br>";
echo $obj -> myFunctionName(). "<br>";




$x = 8;
$y = 3;
echo $x + $y . "<br>";
echo $x - $y . "<br>";
echo $x * $y . "<br>";
echo $x / $y . "<br>";
?>

