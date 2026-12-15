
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

include 'database/connect.php';

if (! empty($_POST["keyword"])) {
    $sql = $conn->prepare("SELECT * FROM kahoodtracker_store WHERE storeName LIKE ? ORDER BY storeName LIMIT 0,6");
    $search = "{$_POST['keyword']}%";
    $sql->bind_param("s", $search);
    $sql->execute();
    $result = $sql->get_result();
    if (! empty($result)) {
        ?>
<ul id="country-list">
<?php foreach ($result as $country) { ?>

<!-- Store ID version -->
    <?php $safeName = htmlspecialchars(json_encode($country["storeName"]), ENT_QUOTES, 'UTF-8'); ?>
    <li onClick='selectCountry(<?php echo $safeName; ?>, "<?php echo $country["storeID"]; ?>");'>
      <?php echo $country["storeName"]; ?> <span class="text-gray-400 text-xs ml-2">#<?php echo $country["storeID"]; ?></span>
    </li> 


<!-- Store Name Version 
    <li onClick="selectCountry('<?php // echo $country["storeName"]; ?>');">
      <?php // echo $country["storeName"]; ?>
    </li>
-->

<?php
        } // end for
        ?>
</ul>
<?php
    } // end if not empty
}
?>