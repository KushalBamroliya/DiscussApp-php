<div class="container">
    <div class="row">
        <div class="col-8">
            <h1 class="heading">Questions</h1>
            <?php
            include("./common/db.php");
            if (isset($_GET['c-id'])) {
                $query = "select * from questions where categoryid = $cid";
            }else if (isset($_GET['u-id'])) {
                $query = "select * from questions where userid = $uid";
            }else if (isset($_GET['latest'])) {
                $query = "select * from questions order by id desc";
            }else if (isset($_GET['search'])) {
                $query = "select * from questions where title like '%$search%'";
            } else {
                $query = "select * from questions";
            }
            $result = $conn->query($query);
            echo "<pre>";
            foreach ($result as $data) {
                $title =  $data['title'];
                $id = $data['id'];
                echo "<div class=' row question-list'>
        <p><a href='?q-id=$id'>$title</a></p>  
         </div>";
            }

            ?>
        </div>
        <div class="col-4">
            <?php include("categorylist.php"); ?>
        </div>
    </div>
</div>