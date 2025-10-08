<?php
session_start();
if(isset($_POST["btn_insert"]))
    {
        include '../conn.php';
        $name=$_POST["cinema _name_text"];
        $city=$_POST["city_text"];
        $location=$_POST["cinema _location_text"];
        $conn =new connec();
        $sql="insert into cinema values(0.'$name','$city','$location')";
        $conn->insert($sql,"Record inserted");
        header("Location:viewcinema.php");
    }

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
                            <h5 class="text-center mt-2" style="color:#008080;">Add cinema</h5>

                                <form method="post">
                                    <div class="container" style="color:#008080;">
                                    
                                    
                                            <label for="email"><b>Cinema Name</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter Cinema Name" name="cinema _name_text" required>

                                            <label for="email"><b> City</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter city" name="city_text" required>

                                            <label for="email"><b>Cinema location</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter Cinema location" name="cinema _location_text" required>


                                            <button type="submit" name="btn_insert" class="btn" style="background-color:#008080;color:white; cursor:pointer;">Insert</button>
                                    </div>
                                </form>
                        
                        </div>
                    </div>
                </div>
            </section>
                    
    <?php
    include("admin_footer.php");
}
?>