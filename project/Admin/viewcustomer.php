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
                            <h5 class="text-center mt-2" style="color:#008080;">Customer Detail</h5>
                            <a href="addcustomer.php">Add customer</a>

                            <table class="table mt-5" border="1" >
                                <thead style="background-color:#008080; color:white;">
                                    <tr>
                                    
                                        <th>id</th>
                                        <th>fName</th>
                                        <th>lName</th>
                                        <th>Email</th>
                                        <th>cell.no</th>
                                        <th>password</th>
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
                                                    <td><?php echo $row["f_name"];?></td>
                                                    <td><?php echo $row["l_name"];?></td>
                                                    <td><?php echo $row["email"];?></td>
                                                    <td><?php echo $row["cell.no"];?></td>
                                                    <td><?php echo $row["password"];?></td>
                                                    
                                                    <td>
                                                        <a href="editlanguage.php?id=<?php echo $row["id"];?>" class="btn btn-primary">Edit</a>
                                                        <a href="editlanguage.php?id=<?php echo $row["id"];?>" class="btn btn-danger">Delete</a>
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