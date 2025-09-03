<?php
session_start();
include "../connection.php";

$question_no="";
$question="";
$opt1="";
$opt2="";
$opt3="";
$opt4="";
$answer="";
$count=0;
$ans="";

$queno=$_GET['question_no'];
if(isset($_SESSION["answer"][$queno]))
{
    $ans=$_SESSION["answer"][$queno];   
}
$res=mysqli_query($link,"select * from questions where category='".$_SESSION['exam_category']."' AND question_no='".$_GET['question_no']."'");
$count=mysqli_num_rows($res);

if($count==0)
{
    echo "over";
}
else
{
    while($row=mysqli_fetch_array($res))
    {
        $question_no=$row["question_no"];
        $question=$row["question"];
        $opt1=$row["opt1"];
        $opt2=$row["opt2"];
        $opt3=$row["opt3"];
        $opt4=$row["opt4"];
    }
    ?>
    <br>
    <table>
        <tr>
            <td style="font-weight:bold;font-size:19px;padding-right:18px;padding-bottom:18px;" colspan="2">
                <?php
                if(strpos($question,'images/') !== false)
                {
                    ?>
                    <img src="admin/<?php echo $question; ?>" height="90" width="90">
                    <?php
                }
                else{
                    echo "(".$question_no.") ".$question;
                }
                ?>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td>
                <input type="radio" id="r1" name="option" value="<?php echo $opt1 ?>" <?php if($ans==$opt1) echo "checked"; ?> onclick="radioclick(this.value,<?php echo $question_no; ?>)"
                <?php
                if($ans==$opt1)
                {
                    echo "checked";
                }
                ?>>
            </td>
            <td style="padding-left:9px">
                <?php
                if(strpos($opt1,'images/') !== false)
                {
                    ?>
                    <img src="admin/<?php echo $opt1; ?>" height="36" width="36">
                    <?php
                }
                else{
                    echo $opt1;
                }
                ?>

            </td>
            </tr>
            <tr>
            <td>
                <input type="radio" id="r2" name="option" value="<?php echo $opt2 ?>" <?php if($ans==$opt2) echo "checked"; ?> onclick="radioclick(this.value,<?php echo $question_no; ?>)"
                <?php
                if($ans==$opt2)
                {
                    echo "checked";
                }
                ?>>
            </td>
            <td style="padding-left:9px">
                <?php
                if(strpos($opt2,'images/') !== false)
                {
                    ?>
                    <img src="admin/<?php echo $opt2; ?>" height="36" width="36">
                    <?php
                }
                else{
                    echo $opt2;
                }
                ?>
            </td>
        </tr>
        <tr>
            <td>
                <input type="radio" id="r3" name="option" value="<?php echo $opt3 ?>" <?php if($ans==$opt3) echo "checked"; ?> onclick="radioclick(this.value,<?php echo $question_no; ?>)"
                <?php
                if($ans==$opt3)
                {
                    echo "checked";
                }
                ?>>
            </td>
            <td style="padding-left:9px">
                <?php
                if(strpos($opt3,'images/') !== false)
                {
                    ?>
                    <img src="admin/<?php echo $opt2; ?>" height="36" width="36">
                    <?php
                }
                else{
                    echo $opt3;
                }
                ?>
            </td>
            
        </tr><tr>
            <td>
                <input type="radio" id="r4" name="option" value="<?php echo $opt4 ?>" <?php if($ans==$opt4) echo "checked"; ?> onclick="radioclick(this.value,<?php echo $question_no; ?>)"
                <?php
                if($ans==$opt4)
                {
                    echo "checked";
                }
                ?>>
            </td>
            <td style="padding-left:9px">
                <?php
                if(strpos($opt4,'images/') !== false)
                {
                    ?>
                    <img src="admin/<?php echo $opt4; ?>" height="36" width="36">
                    <?php
                }
                else{
                    echo $opt4;
                }
                ?>
            </td>
            
        </tr>
    </table>
    <?php
}
?>
