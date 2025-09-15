<?php
    session_start();
            // // tạo kết nối
            // $conn= mysqli_con($servername, $db_username, $db_password, $dbname);
            $conn=mysqli_connect("localhost","root","1Lyasttkq.") or die("Không kết nối được với server");
            
            // kiểm tra kết nối
            if($conn->connect_error){
              die("Kết nối thất bại: " .$conn->connect_error);
            }
            //Chọn CSDL để làm việc
            mysqli_select_db($conn,"web_73dctt26") or die("Không tìm thấy CSDL");
            // nhận dữ liệu từ form đăng nhập
            $nameuser = $_POST['username'];
            $pass = $_POST['password'];
            // create query
            $sql ="SELECT * FROM users WHERE user_name ='$nameuser' AND user_pass='$pass'";
            $kqQuery=mysqli_query($conn,$sql);

            if($kqQuery->num_rows > 0){
                if($row = $kqQuery->fetch_assoc()){
                    $_SESSION['user'] = $nameuser;
                    $_SESSION['user_id'] = $row['ma_user'];
                    header('Location: /PHP_BanKinh/Module/homePage.php');
                    exit();
                }
            } else{
                // sai mat khau hoac ten dang nhap khong dung
                $_SESSION['error']= "Tên đăng nhập hoặc mật khẩu không đúng. Vui lòng nhập lại!";
                header('Location: /PHP_BanKinh/Module/Pages/login.php');
            }
            $conn->close();
?>