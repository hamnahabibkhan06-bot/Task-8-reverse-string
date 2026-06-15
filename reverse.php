<?php
 $user_input=readline("Enter a string you want to reverse : ");

 $charArray=$str_split($user_input);
 $len=count($charArray);

 for($i=0; i<floor($len/2); i++){
    $right_index= $len - 1 - $i;

    $temp = $charArray[$i];
    $charArray[i]=$charArray[$right_index];
    $charArray[$right_index]=$temp;
 }

 $reversedString = implode("",$charArray);

 echo. "Reversed String :" . $reversedString ."\n";
?>