<?php
session_start();

if(empty($_SESSION["admin_username"]))
{
    header("Location:index.php");
}

else
{

    include("admin_header.php");
?>
    
            
            <section>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-2" style="background-color:#008080;">
                            <?php include('admin_sidenavbar.php'); ?>
                        </div>
                        <div class="col-md-10">
                            <h5 class="text-center mt-2" style="color:#008080;">slider Detail</h5>
                            <a href="addslider.php">Add Slider</a>

                            <table class="table mt-5" border="1" >
                                <thead style="background-color:#008080; color:white;">
                                    <tr>
                                    
                                        <th>id</th>
                                        <th>image</th>
                                        <th>Alt.Text</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>






                                    <!-- error i here -->

                                    <?php
                                        // if($result->num_row>0)
                                        {
                                            // while($row=$resul->fetch_assoc())
                                            {
                                                ?>
                                                <tr>
                                                    <td><?php echo $row["id"];?></td>
                                                    <td><img src="<?php echo $row["img_path"];?>" style="height:100px;" alt=""></td>
                                                    <td><?php echo $row["alt"];?></td>
                                                    <td>
                                                        <a href="editslider.php?id=<?php echo $row["id"];?>" class="btn btn-primary">Edit</a>
                                                        <a href="deleteslider.php?id=<?php echo $row["id"];?>" class="btn btn-danger">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                    ?>





                                </tbody>
                            </table>


                        
                        </div>
                    </div>
                </div>
            </section>
                    
    <?php
    include("admin_footer.php");
}
?>