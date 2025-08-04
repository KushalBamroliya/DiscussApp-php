<select class="form-control" name="category" id="category">
    <option value="">Select a Category</option>
    <?php
    include("./common/db.php");
    $query = "select * from category";
    $result = $conn->query($query);
    foreach($result as $category){
        $name = ucfirst($category['name']);
        $id = $category['id'];
        echo "<option value=$id>$name</option>";
    }
    ?>
</select>


