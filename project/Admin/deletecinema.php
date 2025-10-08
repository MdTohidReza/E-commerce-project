<?php
session_start();
$n="";
$c="";
$l="";

if(isset($_POST["btn_delete"]))
    {
        include '../conn.php';
        $id=$_GET["id"];
        $table="cinema";
        $conn =new connec();
        // $sql="insert into cinema values(0.'$name','$city','$location')";
        $conn->delete($table,$id);
        header("Location:viewcinema.php");
    }

if(empty($_SESSION["admin_username"]))
{
    header("Location:index.php");
}

else
{

    include("admin_header.php");


if(isset( $_GET["id"]))
    {
    $id= $_GET["id"];
    $conn=new connec();
    $tbl="cinema";
    $result =$conn->select($tbl,$id);
    if($result->num_rows>0)
    {
        $row=$result->fetch_assoc();
        $n=$row["name"];
        $c=$row["city"];
        $l=$row["location"];
    }
    }

?>
    
            
            <section>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-2" style="background-color:#008080;">
                            <?php include('admin_sidenavbar.php'); ?>
                        </div>
                        <div class="col-md-10">
                            <h5 class="text-center mt-2" style="color:#008080;">Delete cinema Detail</h5>

                                <form method="post">
                                    <div class="container" style="color:#008080;">
                                    
                                    
                                            <label for="email"><b>Cinema Name</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter Cinema Name" name="cinema _name_text" value="<?php echo $n;?>" required>

                                            <label for="email"><b> City</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter city" name="city_text"  value="<?php echo $c ;?>" required>

                                            <label for="email"><b>Cinema location</b></label>
                                            <input type="text" style="border-radius:30px;" placeholder="Enter Cinema location" name="cinema _location_text"  value="<?php echo $l;?>" required>

                                        <a  href="viewcinema.php" class="btn" style="background-color:#008080;color:white; cursor:pointer;">Cancel</a>
                                            <button type="submit" name="btn_delete" class="btn" style="background-color:#008080;color:white; cursor:pointer;">Delete</button>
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