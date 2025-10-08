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
                            <h5 class="text-center mt-2" style="color:#008080;">Movie Detail</h5>
                            <a href="addmovie.php">Add Movie</a>

                            <table class="table mt-5" border="1" >
                                <thead style="background-color:#008080; color:white;">
                                    <tr>
                                    
                                        <th>Banner</th>
                                        <th>Name</th>
                                        <th>Release Date</th>
                                        <th>Industry</th>
                                        <th>Language</th>
                                        <th>Movie Duration</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td scope="row"></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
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