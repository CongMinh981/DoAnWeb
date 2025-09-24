<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenCM - Website bán cây cảnh</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header>
    <div class="logo-box">
        <div class="logo">
            <h1>🌿 GreenCM</h1>
            <p>Không gian xanh cho ngôi nhà bạn</p>
        </div>
    </div>

    <!-- Slideshow -->
    <div class="slideshow-container">
        <div class="slide fade">
            <img src="assets/images/cay1.jpg" alt="Cây cảnh 1">
        </div>

        <div class="slide fade">
            <img src="assets/images/cay2.jpg" alt="Cây cảnh 2">
        </div>

        <div class="slide fade">
            <img src="assets/images/cay3.jpg" alt="Cây cảnh 3">
        </div>

        <div class="slide fade">
            <img src="assets/images/cay4.jpg" alt="Cây cảnh 4">
        </div>

        <!-- Nút điều hướng -->
        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
        <a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>

    <!-- Chấm chọn ảnh -->
    <div class="dots" style="text-align:center">
        <span class="dot" onclick="currentSlide(1)"></span> 
        <span class="dot" onclick="currentSlide(2)"></span> 
        <span class="dot" onclick="currentSlide(3)"></span> 
        <span class="dot" onclick="currentSlide(4)"></span> 
    </div>
</header>
