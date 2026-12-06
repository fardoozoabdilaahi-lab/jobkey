


<?php
require_once'../includes/headers.php';
?>
<div class="wrapper">
  <?php 
  require_once'../includes/navbar.php';
  require_once'../includes/sidebar.php';
  ?>

  <div class="content-wrapper">

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Students List</h3>
              </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>StudentID</th>
                      <th>StudentName</th>
                      <th>StudentPhone</th>
                      <th>SudentAddrress</th>
                      <th>RegDate</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                 
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <?php

         require_once '../includes/Footers.php';
     ?>
</div>
<?php
require_once '../includes/jscript.php';
?>