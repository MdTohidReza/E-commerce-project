<?php
session_start();
$imgsrc="";
$alt_txt="";


if(isset($_POST["btn_update"]))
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
        $id_GET["id"];
        $conn = new connce();
        $sql="update cinema set img_path='$target_file',alt='$alt'";
        $con->update($sql,"Record inserted");
        header("Location:viewslider.php");
    }
    else{
        echo"sorry,there is an error uploading your file";
    }
        include '../conn.php';
    $img_path=$_POST[""];
    $alt=$_POST[""];
        // $sql="insert into cinema values(0.'$name','$city','$location')";
        $conn->update($sql,"Record updated");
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
    $tbl="slider";
    $result =$conn->select($tbl,$id);
    if($result->num_rows>0)
    {
        
        $$imgsr=$row["img_path"];
    
        $alt_txt=$row["alt"];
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
                            <h5 class="text-center mt-2" style="color:#008080;">Update Slider</h5>

                            
                                <form method="post" enctype="multipart/form-data" class="mt-5">
                                    <div class="container" style="color:#008080;">
                                    
                                    
                                            <label><b>Select Image</b></label>
                                            <input type="file" name="fileToUpload" id="fileToUpload" style="border-radius:30px;" value="<?php echo $imgsrc;?>" required>
                                            <br><br>
                                                <img src="../<?php echo $imgsrc;?>"alt="<?php echo $alt;?>" style="width:150px;">
                                            <br><br>


                                            <label><b>Alternate Image</b></label>
                                            <input type="text" name="slide_at_txt" placeholder="enter Alternate" style="border-radius:30px;" value="<?php echo $alt;?>" required>


                                            <button type="submit" name="btn_update" class="btn" style="background-color:#008080;color:white; cursor:pointer;">Delete</button>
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