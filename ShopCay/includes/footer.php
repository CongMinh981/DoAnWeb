<footer class="footer">
  <div class="footer-container">
    <!-- Cột 1: Logo -->
    <div class="footer-column footer-left">
      <img src="assets/images/logo.png" alt="GreenCM" class="footer-logo">
      <p>GreenCM</p>
      <p>Không gian xanh cho ngôi nhà bạn</p>
    </div>

    <!-- Cột 2: Liên hệ -->
    <div class="footer-column footer-center">
      <h3>Liên hệ</h3>
      <p>📍 Số 1277, Đường Giải Phóng, Hà Nội</p>
      <p>📧 cminh857@gmail.com</p>
      <p>📞 0363352119</p>
    </div>

    <!-- Cột 3: Mua hàng -->
    <div class="footer-column footer-right">
      <h3>Mua hàng</h3>
      <a href="#">Những Câu Hỏi Thường Gặp</a>
      <a href="#">Hướng Dẫn Mua Hàng</a>
      <a href="#">Hướng Dẫn Thanh Toán</a>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 GreenCM. All rights reserved.</p>
  </div>
</footer>

</div>
<script>
let slideIndex = 1; 
let autoSlide;

function showSlides(n) {
    let slides = document.getElementsByClassName("slide");
    let dots = document.getElementsByClassName("dot");
    
    if (n > slides.length) { slideIndex = 1 }
    if (n < 1) { slideIndex = slides.length }
    
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    for (let i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
}

function plusSlides(n) {
    clearTimeout(autoSlide); 
    showSlides(slideIndex += n);
    autoSlide = setTimeout(autoPlay, 4000);
}

function currentSlide(n) {
    clearTimeout(autoSlide); 
    showSlides(slideIndex = n);
    autoSlide = setTimeout(autoPlay, 4000);
}

function autoPlay() {
    slideIndex++;
    showSlides(slideIndex);
    autoSlide = setTimeout(autoPlay, 4000);
}

// Bắt đầu slideshow
document.addEventListener("DOMContentLoaded", () => {
    showSlides(slideIndex); // hiển thị slide đầu tiên
    autoSlide = setTimeout(autoPlay, 4000);
});
</script>
</html>
