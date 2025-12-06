<section class="app-container">
    <p>Tải ứng dụng WN</p>
    <div class="app-google">
        <img src="images/appstore.jpg" alt="Tải từ App Store">
        <img src="images/googleplay.jpg" alt="Tải từ Google Play">
    </div>
    <p>Nhận bản tin WN</p>
    <input type="text" placeholder="Nhập email của bạn...">
</section>

<div class="footer-top">
    <li><a href=""><img src="images/dathongbao.png" alt=""></a></li>
    <li><a href="">Liên hệ</a></li>
    <li><a href="">Tuyển dụng</a></li>
    <li><a href="">Giới thiệu</a></li>
    <li>
        <a href=""><i class="ri-facebook-fill"></i></a>
        <a href=""><i class="ri-twitter-x-fill"></i></a>
        <a href=""><i class="ri-youtube-fill"></i></a>
    </li>
</div>
<div class="footer-center">
    <p>Công ty Cổ phần Dự Kim với số đăng ký kinh doanh: 0105777650 <br>
    Địa chỉ đăng ký: Tổ dân phố Tháp, P.Đại Mỗ, Q.Nam Từ Liêm, TP.Hà Nội, Việt Nam - 0243 205 2222 <br>
    Đặt hàng online : <b>0246 662 3434</b> .
    </p>
</div>
<div class="footer-bottom">@WN All rights reserved</div>
</body>

<script>
    const imgPosition = document.querySelectorAll(".slider-container img")
    const imgContainer = document.querySelector('.slider-container')
    let imgNuber = imgPosition.length
    let index = 0

    if(imgPosition.length > 0){
        function imgSlide() {
            index++;
            if (index >= imgNuber) index = 0;
            imgContainer.style.transform = `translateX(-${index * 100}%)`;
        }
        setInterval(imgSlide, 5000)
    }

    const header = document.querySelector("header")
    window.addEventListener("scroll", function(){
        let x = window.pageYOffset
        if(x > 0){
            header.classList.add("sticky")
        }
        else {
            header.classList.remove("sticky")
        }
    })
</script>
</html>