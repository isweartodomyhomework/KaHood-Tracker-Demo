
<?php /*
  $conn = mysqli_connect("localhost","root","","tracker");
  $res=mysqli_query($conn,"SELECT * FROM kahoodtracker_store");

  $data=array();
  while ($row=mysqli_fetch_assoc($res)){
      $data[]=$row;
  }
  echo json_encode($data); */
?>

<?php
/* https://phppot.com/jquery/jquery-ajax-autocomplete-country-example/ */

include '../database/connect.php';

if (! empty($_POST["keyword"])) {
    $sql = $conn->prepare("SELECT * FROM kahoodtracker_store WHERE storeID LIKE ? ORDER BY storeID LIMIT 0,6");
    $search = "{$_POST['keyword']}%";
    $sql->bind_param("s", $search);
    $sql->execute();
    $result = $sql->get_result();
    if (! empty($result)) {
        ?>
<ul id="country-list">
<?php foreach ($result as $country) { ?>

<!-- Store ID version -->
    <li>
      [ ! ] Store ID is already been used: <br>  
      <b><?php echo $country["storeID"]; ?> </b> - <?php echo $country["storeName"]; ?>
    </li> 


<?php
        } // end for
        ?>
</ul>
<?php
    } // end if not empty
}
?>