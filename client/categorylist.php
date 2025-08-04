<div>
    <h1 class="heading">categories</h1>
    <?php

            include("./common/db.php");
            // include('./client/commonfile.php'); 
            $query = "select * from category";
            $result = $conn->query($query);
            echo "<pre>";
            foreach ($result as $data) {
                $name = ucfirst($data['name']);
                $id = $data['id'];
                echo "<div class=' row question-list'>
        <p><a href='?c-id=$id'> $name</a></p>  
         </div>";
            }

    ?>
</div>