<?php
include 'db/dbconnect.php';
$aid = $_SESSION['aid'];
$sql = "SELECT account.aid, "
        . "account.firstname, "
        . "post.pid, "
        . "post.post_text, "
        . "post.post_date, "
        . "post.post_time "
        . "FROM ACCOUNT INNER JOIN post "
        . "ON account.aid= post.aid;";
$result=$con->query($sql);

while ($row = mysqli_fetch_assoc($result)) {

    echo "<div class='post'>";
        echo "<div class='top'>";
            echo "<div class='post-pic'></div>";

            echo "<div class='post-time'>";
                echo "<span class='name'>";
                    echo $row['firstname'] ?? "User"; // safer
                echo "</span><br>";

                echo "<span class='time'>";
                    echo $row['post_time'];
                echo "</span>";
            echo "</div>";
        echo "</div>";

        echo "<div class='post-text'>";
            echo $row['post_text'];
        echo "</div>";

        echo "<div class='action-btn'>";

            echo "<div class='btns'>";
                echo "<img src='views/resources/like.png' width='20px'>";
                echo " Like";
            echo "</div>";

            echo "<div class='btns'>";
                echo "<img src='views/resources/comment.png' width='20px'>";
                echo " Comment";
            echo "</div>";

            echo "<div class='btns'>";
                echo "<img src='views/resources/share.png' width='20px'>";
                echo " Share";
            echo "</div>";

        echo "</div>";
    echo "</div>";
}

        

