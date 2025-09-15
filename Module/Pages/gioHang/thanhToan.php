<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">


</head>
<body>
  <div class="content">
    <div class="main">
        <div class="main-header">
            <a href="">
                <h3 class="logo-text"> Mắt Kính LICTIONS-..........</h3>
            </a>
         <div class="breadcrum">
            <ul>
                <li><a href="">Giỏ hàng </a></li>
                <li>Thông tin giao hàng</li>
            </ul>
        </div>
    </div>
        <div class="main-content">
            <a href="">
                <h4 class="section-header">Thông tin giao hàng</h4>
            </a>
            <div class="section-content">
                <ul>
                    <li>Bạn đã có tài khoản?</li>
                    <li><a href="">Đăng nhập </a></li>
                 </ul>
            </div>
            <div class="forminput">
                <div class="form-floating">
                    <label for="floatingName">Họ và tên</label>
                    <input type="password" class="form-control" id="floatingName" placeholder="Họ và tên">
                </div>
                <div class="form-floating">
                    <label for="floatingFN">Số điện thoại</label>
                    <input type="number" class="form-control" id="floatingFN" placeholder="Số điện thoại">
                </div>
                <div class="form-floating">
                    <label for="floatingAddress">Địa chỉ</label>
                    <input type="text" class="form-control" id="floatingAddress" placeholder="Địa chỉ">
                </div>
            </div>
        
            <div class="section-payment-method">
                        <div>
                            <input type="radio" id="COD" name="fav_language" value="0">
                            <label for="0">Thanh toán khi nhận hàng(COD)</label><br>
                        </div>
                        <div>
                            <input type="radio" id="Bank" name="fav_language" value="1">
                            <label for="1">Thanh toán qua ngân hàng</label><br>
                        </div>
                        <div>
                            <input type="radio" id="MOMO" name="fav_language" value="2">
                            <label for="2">Ví MOMO</label>
                        </div>
                        
                        <button class="Giaohang" type="submit">Hoàn tất đơn hàng</button>

            </div>
        
        </div>



        
    </div>

    <div class="sidebar">
        <div class="sidebar1">
            
            <div class="sidebar-content">
                <img src="images/product/product-1.png" alt="" class="img">
                <p>Gọng kính 1</p>
            </div>
            
            <div class="sidebar-pay">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Mã giảm giá" aria-label="1" aria-describedby="basic-addon1">
                    <button type="button" >Sử dụng</button>
                </div>
                <div class="cost">
                    <p> 
                        Phí giao hàng: 35.000đ</br>
                        Phí tạm tính: 500.000đ</br>
                        Tổng cộng: 535.000đ
                    </p>           
                </div>
            </div>
        </div>
        </div>
    </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script> 
</body>
</html>