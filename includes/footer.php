<script>
  <?php
  if (isset($swalSuccess)) {
  ?>
    Swal.fire({
      title: "Success!",
      text: "<?php echo $swalSuccess ?>",
      icon: "success"
    }).then((result) => {
      location.href = location.href;
    });
  <?php
  } else if (isset($swalError)) {
  ?>
    Swal.fire({
      title: "Error!",
      text: "<?php echo $swalError ?>",
      icon: "error"
    }).then((result) => {
      location.href = location.href;
    });
  <?php
  }
  ?>
</script>

</body>

</html>