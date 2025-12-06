<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <title>WN-Project</title>
</head>
<body>
<header>
    <div class="logo">
        <a href="index.php"><img style="width: 70px;" src="images/logo.png" alt="Logo"></a>
    </div>
    
    <div class="menu">
        <li><a href="category.php">SẢN PHẨM</a></li>
        
        <li><a href="category.php?id=4">&nbsp;&nbsp;&nbsp;ÁO&nbsp;&nbsp;&nbsp;</a></li>
        <li><a href="category.php?id=5">&nbsp;&nbsp;QUẦN&nbsp;&nbsp;</a></li>
        <li><a href="category.php?id=6">&nbsp;ĐỒ LÓT&nbsp;</a></li>
        <li><a href="category.php?id=7">&nbsp;PHỤ KIỆN</a></li>
    </div>
    
    <div class="others">
       <li>
           <form action="search.php" method="GET" style="display: flex; align-items: center;">
               <input type="text" name="keyword" placeholder="tìm kiếm" required style="border: none; border-bottom: 1px solid #333; outline: none; background: transparent;">
               <button type="submit" style="background: transparent; border: none; cursor: pointer;">
                   <i class="ri-search-2-line"></i>
               </button>
           </form>
       </li>
       
       <li>
           <a href="cart.php">
               <i class="ri-shopping-cart-2-line"></i>
               <span style="color:red; font-weight:bold;">
                   (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
               </span>
           </a>
       </li>
    </div>
</header>   