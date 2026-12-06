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
                <h3 class="card-title">Registration From</h3>
              </div>
              <div class="card-body">
                              
           <form action="AddStudents.php" method="POST">
             
                <div class="row">
                  <div class="col-6">
                    <input type="text" class="form-control" name="StudentName" placeholder="Student Name">
                  </div>
                  <div class="col-6">
                    <input type="number" class="form-control"  name="Studentphone" placeholder="Student phone">
                  </div>
                  <div class="col-6">
                    <input type="text" class="form-control" name="StudentAddress" placeholder="Student Address">
                  </div>

                  <div class="col-6">
                    <input type="date" class="form-control" >
                  </div>


                </div>
                  <div class="card-footer">
                  <button type="submit" class="btn btn-primary" name="RegDate">Save</button>
                 
                </div>
            </form>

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