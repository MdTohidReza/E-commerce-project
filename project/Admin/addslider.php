<?php
session_start();
if(isset($_POST["btn_insert"]))
    {
        $alt=$_POST["slider_alt_txt"];

    $target_dir = "images/";
    $target_file = $target_dir.$_FILES["filesupload"]["name"];

    $target_dir_01 = "../images/";
    $target_file_01 = $target_dir.$_FILES["filesupload"]["name"];

    $uploadOk =1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    IF(move_uploaded_file($_FILE["filetoupload"]["temp_name"],$target_file_01))
    {
        include "../conn.php";
        $conn=new connce();
        $sql="insert into slider values (0,'$target_file','$alt')";
        $con->insert($sql,"Record inserted");
        header("Location:viewslider.php");
    }
    else{
        echo"sorry,there is an error uploading your file";
    }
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
                            <h5 class="text-center mt-2" style="color:#008080;">Add Slider</h5>

                                <form method="post" enctype="multipart/form-data" class="mt-5">
                                    <div class="container" style="color:#008080;">
                                    
                                    
                                            <label><b>Select Image</b></label>
                                            <input type="file" name="fileToUpload" id="fileToUpload" style="border-radius:30px;" required>
                                            <br><br>


                                            <label><b>Alternate Image</b></label>
                                            <input type="text" name="slide_at_txt" placeholder="enter Alternate" style="border-radius:30px;" required>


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