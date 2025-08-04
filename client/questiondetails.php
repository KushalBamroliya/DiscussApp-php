<div class="container">
    <h1 class="heading">Question</h1>
    <div class="row">
        <div class="col-8">
            <?php
            include("./common/db.php");
            $query = "select * from questions where id = $qid";
            $result = $conn->query($query);
            $row = $result->fetch_assoc();
            // print_r($rows['']);
            $cid = $row['categoryid'];
            echo "<h4 class='margin-bottom-15'>Question : " . $row['title'] . "</h4> <p class='margin-bottom-15'>" . $row['description'] . "</p> ";
            include("answer.php");
            ?>
            <form action="./server/request.php" method="post">
                <input type="hidden" name="questionid" value="<?php echo $qid ?>">
                <textarea name="answer" class="form-control margin-bottom-15" placeholder="your answer..." id=""></textarea>
                <button name="" class="btn btn-primary">write your answer</button>
            </form>
        </div>
        <div class="col-4">
            <h3>Question for same category</h3>
            <?php
            $categoryname = "select name from category where id = $cid";
            $categoryresult = $conn->query($categoryname);
            $categoryRow = $categoryresult->fetch_assoc();
            echo "<h5 class='categoryname'>". ucfirst($categoryRow['name']) ."</h5>";

            $query = "select * from questions where categoryid = $cid && id!='$qid'";

            $result = $conn->query($query);
            foreach ($result as $row) {
                $id = $row['id'];
                $title = $row['title'];
                echo "<div class='question-list'>
                <h4><a href= '?q-id=$id'>$title</a></h4>
                </div>";
            }

            ?>

        </div>
    </div>
</div>