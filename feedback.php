<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet" />
    <title>Herbalicioushoot : Your request has been accepted!</title>
    <meta property="og:title" content="Herbalicioushoot : Your request has been accepted!" />
    <meta property="og:image" content="logo2.png" />
    
    <meta property="og:description" content="Herbalicioushoot : Your request has been accepted!" />
    <meta name="description" content="Herbalicioushoot : Your request has been accepted!" />
    <link rel="shortcut icon" href="{logo_img}" type="image/x-icon" />
    

    <style>
      :root{
        --cb-1: linear-gradient(150deg, #ff6b6b, #f7b32b 80%);
        --cb-2: linear-gradient(150deg, #43cea2, #185a9d 80%);
        --cb-3: linear-gradient(150deg, #8e2de2, #4a00e0 80%);
        --cb-4: linear-gradient(150deg, #ff9966, #ff5e62 80%);
        --cb-5: linear-gradient(150deg, #00c6ff, #0072ff 80%);

        --cq-1: linear-gradient(145deg, transparent 35%, #ff6b6b, #f7b32b);
        --cq-2: linear-gradient(145deg, transparent 35%, #43cea2, #185a9d);
        --cq-3: linear-gradient(145deg, transparent 35%, #8e2de2, #4a00e0);
        --cq-4: linear-gradient(145deg, transparent 35%, #ff9966, #ff5e62);
        --cq-5: linear-gradient(145deg, transparent 35%, #00c6ff, #0072ff);
      }

      *{
        box-sizing: border-box;
      }

      html {
        scroll-behavior: smooth;
      }

      body{
        direction: ltr;
        font-family: 'Cairo', sans-serif !important;
        font-size: clamp(13px, 4vw, 16px);
        margin: 0;
        padding: 0px;
        line-height:  1.3;
        position: relative;
        width: 100%;
        background-position: center;
        background-size: cover;
      }

      body::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url(graphics/bg-overlay_1366x7680.png);
        background-attachment: fixed;
        background-position: center;
        background-color: #212121f5;
        background-size: cover;
        z-index: -1;
      }

      h1,
      h2,
      h3,
      h4,
      h5,
      p{
        padding: 0;
        margin: 0;
      }

      p, li{
        padding: 5px 0;
        line-height: 2.4;
      }

      li{
        margin: 0 5px;
      }

      a{
        text-decoration: none;
        color: inherit;
        cursor: pointer;
      }

      img{
        display: block;
        max-width: 100%;
        max-height: 100%;
      }

      ul{
        margin: 0;
        padding: 0;
      }

      .main-container{
        width: auto;
        padding-right: 25px;
        padding-left: 25px;
        margin-right: auto;
        margin-left: auto;
      }

      @media screen and (min-width: 480px) {
        .main-container{
        max-width: 450px;
        }
      }
      @media screen and (min-width: 575px){
        .main-container{
          max-width: 540px;
        }
      }
      @media screen and (min-width: 768px) {
        .main-container{
        max-width: 730px;
        }
      }
      @media screen and (min-width: 992px) {
        .main-container{
          max-width: 960px;
        }
      }

      @media screen and (min-width: 1200px){
        .main-container{
          max-width: 1170px;
          }
      }

      @media (min-width: 1400px){
        .main-container{
          max-width: 1274px;
        }
      }

      .privacy__block-lay{
        background-color: #212121;
      }

      .privacy__block{
        padding: 68px 0;
        overflow: hidden;
        width: 100%;
      }

      .content-privacy{
        opacity: 0.8;
        font-size: clamp(16px, 4vw, 18px);
        color: #fff;
        text-align: justify;
      }

      .content-privacy a{
        transition: 0.3s ease;
        color: #fff;
      }

      .content-privacy a:hover{
        opacity: 0.5;
      }

      .header-lay{
        position: absolute;
        width: 100%;
        left: 0;
        top: 0;
        z-index: 2;
      }

      .header{
        padding: 17px 0;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
      }

      .logo{
        gap: 14px;
        flex-direction: row;
        display: flex;
        align-items: center;
      }

      .logoImg img{
        width: 31px;
      }

      .logoTitle h2{
        transition: 0.3s ease;
        color: #fff;
        font-size: clamp(14px, 4vw, 18px);
        margin: 0;
      }

      .logoTitle h2:hover{
        opacity: 0.5;
      }

      .navigation{
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 17px;
      }

      .nav-link{
        transition: 0.3s ease;
        color: #fff;
        font-size: clamp(14px, 4vw, 16px);
      }

      .nav-link:hover{
        opacity: 0.5;
      }

      .header-contact{
        display: flex;
        flex-direction: row-reverse;
        align-items: center;
        gap: 14px;
      }

      .header-contact__link{
        padding: 4px;
        transition: 0.3s ease;
        background: #009500;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
      }

      .header-contact__link svg{
        fill: #fff;
        width: 22px;
        height: 22px;
      }

      .header-contact__link:hover{
        opacity: 0.5;
      }

      .header-hero{
        position: relative;
        padding: 115px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 50vh;
        text-align: center;
      }

      .header-hero h1{
        text-transform: inherit;
        font-size: clamp(50px, 6vw, 80px);
        -webkit-text-fill-color: transparent;
        background: var(--cb-3);
        -webkit-background-clip: text;
        display: inline-block;
      }

      .banner__scroll-down {
        position: absolute;
        z-index: 2;
        width: 100%;
        bottom: 17px;
        display: flex;
        justify-content: center;
      }

      .banner__scroll-down a {
        animation: fadebottom 3.6s ease-in-out infinite;
      }

      @keyframes fadebottom {
        0% {
          opacity: 1;
          transform: translateY(0);
        }

        25% {
          opacity: 0;
          transform: translateY(17px);
        }

        30% {
          opacity: 0;
          transform: translateY(0);
        }

        45% {
          opacity: 1;
          transform: translateY(0);
        }

        100% {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .banner__scroll-icon {
        width: 55px;
        height: 55px;
        fill: #fff;
      }

      .main-button{
        border: 1px solid #fff;
        cursor: pointer;
        font-weight: bold;
        transition: 0.5s ease;
        padding: 14px 25px;
        font-size: clamp(16px, 4vw, 18px);
        text-align: center;
        background-color: #009500;
        color: #fff;
      }

      .main-button:hover{
        border: 1px solid #009500;
        color: #009500;
        background-color: #fff;
      }

      .stats-lay{
        background-color: #212121;
      }

      .stats{
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        flex-direction: row-reverse;
        padding: 106px 0;
      }

      .stats h2{
        font-size: clamp(22px, 4vw, 30px);
        color: #fff;
        flex: 1;
      }

      .stats-box{
        flex: 3;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
      }

      .stats-card{
        display: flex;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        gap: 5px;
      }

      .stats-card h1{
        color: #ffffffb3;
        font-size: clamp(14px, 4vw, 16px);
      }

      .stats-card h5{
        color: #009500;
        font-size: clamp(22px, 4vw, 40px);
      }

      .aboutus-lay{
        position: relative;
        width: 100%;
        background-position: center;
        background-size: cover;
      }

      .aboutus-lay::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url(graphics/bg-overlay_1366x7681.png);
        background-attachment: fixed;
        background-position: center;
        background-color: #212121f5;
        background-size: cover;
        z-index: -1;
      }

      .aboutus{
        display: flex;
        justify-content: space-between;
        gap: 68px;
        flex-direction: row-reverse;
        padding: 106px 0;
      }

      .aboutus-text{
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: start;
        gap: 25px;
        flex: 1;
      }

      .aboutus-text h2{
        color: #fff;
        font-size: clamp(30px, 4vw, 40px);
      }

      .aboutus-text p{
        padding: 0;
        color: #ffffffb3;
        font-size: clamp(16px, 4vw, 18px);
      }

      .aboutus-img {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 1;
        overflow: hidden;
      }

      .aboutus-img img {
        object-fit: cover;
        max-width: 100%;
        max-height: 100%;
        width: 60%;
        height: 60%;
        transition: 0.3s ease;
      }

      .aboutus-img__first {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 2;
      }

      .aboutus-img__first:hover, .aboutus-img__second:hover{
        width: 100%;
        height: 100%;
        z-index: 2;
      }

      .aboutus-img__second {
        position: absolute;
        bottom: 0;
        right: 0;
        z-index: 1;
      }

      .tarif-lay{
        padding: 68px 0;
        background-color: #212121;
      }

      .tarif{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
      }

      .tarif-card{
        display: flex;
        flex-direction: column;
        gap: 17px;
        background-color: #121212;
        padding: 25px;
      }

      .tarif-card:nth-child(2){
        box-shadow: rgba(255, 255, 255, 0.35) 0px 5px 15px;
      }

      .tarif-title{
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .tarif-title h2{
        color: #fff;
        font-size: clamp(22px, 4vw, 30px);
      }

      .tarif-title h5{
        color: #009500;
        font-size: clamp(30px, 4vw, 40px);
      }

      .tarif-title h5 span{
        color: rgb(111,111,111);
        font-size: clamp(18px, 4vw, 22px);
      }

      .line-card{
        width: 100%;
        height: 2px;
        background-color: rgba(255, 255, 255, 0.05);
      }

      .tarif-content{
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 25px;
      }

      .tarif-content ul{
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 17px;
      }

      .tarif-content ul li{
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 14px;
      }

      .tarif-content ul li h5{
        flex: 1;
        font-weight: normal;
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .tarif-content ul li svg{
        width: 17px;
        height: 17px;
        fill: #009500;
      }

      .pricing_main_filter--cardtu, .fare_wrapper-boxlm, .basis_filter--cardtu, .pad_indent_filter--cardtu, .indent_filter--cardtu, .indentPadding_transaction__boxjk{
        background: none !important;
        padding: 0 !important;
      }

      .our-service_lay{
        position: relative;
        width: 100%;
        background-position: center;
        background-size: cover;
      }

      .our-service_lay::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url(graphics/bg-overlay_1366x7681.png);
        background-attachment: fixed;
        background-position: center;
        background-color: #212121f5;
        background-size: cover;
        z-index: -1;
      }

      .our-service{
        display: flex;
        align-items: center;
        flex-direction: column;
        gap: 68px;
        padding: 68px 0;
      }

      .our-service-title{
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 25px;
      }

      .our-service-title h2{
        color: #fff;
        font-size: clamp(30px, 4vw, 40px);
      }

      .our-service-title p{
        padding: 0;
        color: #ffffffb3;
        font-size: clamp(16px, 4vw, 18px);
      }

      .our-service_box{
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
      }

      .our-service_card{
        align-items: start;
        background-color: #212121;
        padding: 17px;
        display: flex;
        gap: 17px;
        flex-direction: column-reverse;
      }

      .our-service_svg{
        padding: 4px;
        background: #009500;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
      }

      .our-service_svg svg{
        fill: #fff;
        width: 25px;
        height: 25px;
      }

      .our-service_card span{
        width: 50px;
        height: 2px;
        background-color: rgba(255, 255, 255, 0.2);
      }

      .our-service_card h5{
        flex: 1;
        font-weight: normal;
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .article-lay{
        background-color: #212121;
      }

      .article {
        padding: 68px 0;
      }

      .article-title {
        margin-bottom: 68px;
        text-align: center;
        font-size: clamp(30px, 4vw, 40px);
        color: #fff;
      }

      .article-block {
        overflow: hidden;
        position: relative;
      }

      .article-block-image {
        clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
        object-fit: contain;
        float: left;
        width: 40%;
        margin: 35px;
        margin-top: 0;
        margin-left: 0;
      }

      .article-block-content {
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .article-block-content ul {
        list-style: inside;
      }

      .article-price {
        margin-top: 35px;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 5px;
      }

      .article-price h5{
        color: #fff;
        font-size: clamp(30px, 4vw, 40px);
        font-weight: bold;
      }

      .reviews-lay{
        position: relative;
        width: 100%;
        background-position: center;
        background-size: cover;
      }

      .reviews-lay::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url(graphics/bg-overlay_1366x7681.png);
        background-attachment: fixed;
        background-position: center;
        background-color: #212121f5;
        background-size: cover;
        z-index: -1;
      }

      .reviews {
        display: flex;
        flex-direction: column;
        gap: 68px;
        padding: 68px 0;
      }

      .reviews h2{
        color: #fff;
        font-size: clamp(30px, 4vw, 40px);
        text-align: center;
      }

      .reviews-container {
        direction: initial;
        width: 100%;
        height: 100%;
        overflow: hidden;
        position: relative;
      }

      .reviews-slider {
        display: flex;
        transition: transform 0.5s ease-in-out;
        width: 100%;
      }

      .reviews-card {
        min-width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 17px;
        justify-content: center;
      }

      .reviews-card h5 {
        color: #fff;
        font-size: clamp(22px, 4vw, 30px);
      }

      .reviews-card img {
        border: 2px solid #009500;
        width: 222px;
        height: 222px;
        object-fit: cover;
        border-radius: 0%;
      }

      .reviews-card p {
        opacity: 0.8;
        font-size: clamp(16px, 4vw, 18px);
        color: #fff;
        padding: 0;
      }

      .fields-form_lay{
        padding: 68px 0;
        background-color: #212121;
      }

      .fields-form {
        border-radius: 25px;
        background: linear-gradient(#212121, #212121) padding-box,
        var(--cq-3) border-box;
        border: 2px solid transparent;
        padding: 25px;
        width: 70%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
      }

      .fields-title{
        text-align: center;
        margin-bottom: 35px;
        font-size: clamp(30px, 4vw, 40px);
        color: #fff;
      }

      .input-container {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .input-container label{
        color: #717171;
      }

      .input-container .input-form-box__part, .input-container .textarea-form-box__part, .form button {
        outline: none;
        margin: 5px 0;
      }

      .input-container .input-form-box__part {
        transition: 0.3s ease;
        border: none;
        border-radius: 14px;
        border: 2px solid #414141;
        color: #fff;
        background-color: transparent;
        padding: 17px;
        font-size: 16px;
        line-height: 20px;
      }

      .input-container .textarea-form-box__part {
        transition: 0.3s ease;
        border: none;
        border-radius: 14px;
        border: 2px solid #414141;
        color: #fff;
        background-color: transparent;
        padding: 17px;
        font-size: 16px;
        line-height: 20px;
        resize: vertical;
        min-height: 35px;
        max-height: 101px;
      }

      .input-container .input-form-box__part:hover, .input-container .textarea-form-box__part:hover, .input-container .input-form-box__part:focus, .input-container .textarea-form-box__part:focus{
        border: 2px solid #009500;
      }

      .input-container .input-form-box__part::placeholder, .input-container .textarea-form-box__part::placeholder{
        color: #717171;
      }

      .check{
        transition: 0.3s ease;
        color: #ffffffb3;
      }

      .check:hover{
        opacity: 0.5;
      }

      .form-check {
        color: #ffffffb3;
        display: flex;
        align-items: center;
        gap: 14px;
        justify-content: flex-start;
        padding: 17px 0;
      }

      .form-check .form-check-input{
        margin: 0;
      }

      .submit-form {
        margin: 0 auto !important;
      }

      .ui-checkbox {
        --primary-color: #1677ff;
        --secondary-color: #fff;
        --primary-hover-color: #4096ff;
        --checkbox-diameter: 20px;
        --checkbox-border-radius: 5px;
        --checkbox-border-color: #d9d9d9;
        --checkbox-border-width: 1px;
        --checkbox-border-style: solid;
        --checkmark-size: 1.2;
      }

      .ui-checkbox,
      .ui-checkbox *,
      .ui-checkbox *::before,
      .ui-checkbox *::after {
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
      }

      .ui-checkbox {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: var(--checkbox-diameter);
        height: var(--checkbox-diameter);
        border-radius: var(--checkbox-border-radius);
        background: var(--secondary-color);
        border: var(--checkbox-border-width) var(--checkbox-border-style) var(--checkbox-border-color);
        -webkit-transition: all 0.3s;
        -o-transition: all 0.3s;
        transition: all 0.3s;
        cursor: pointer;
        position: relative;
      }

      .ui-checkbox::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        -webkit-box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
        box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
        border-radius: inherit;
        opacity: 0;
        -webkit-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
        -o-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
        transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
      }

      .ui-checkbox::before {
        top: 40%;
        left: 50%;
        content: "";
        position: absolute;
        width: 4px;
        height: 7px;
        border-right: 2px solid var(--secondary-color);
        border-bottom: 2px solid var(--secondary-color);
        -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(0);
        -ms-transform: translate(-50%, -50%) rotate(45deg) scale(0);
        transform: translate(-50%, -50%) rotate(45deg) scale(0);
        opacity: 0;
        -webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
        -o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
        transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
      }

      .ui-checkbox:hover {
        border-color: var(--primary-color);
      }

      .ui-checkbox:checked {
        background: var(--primary-color);
        border-color: transparent;
      }

      .ui-checkbox:checked::before {
        opacity: 1;
        -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
        -ms-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
        transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
        -webkit-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
        -o-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
        transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
      }

      .ui-checkbox:active:not(:checked)::after {
        -webkit-transition: none;
        -o-transition: none;
        -webkit-box-shadow: none;
        box-shadow: none;
        transition: none;
        opacity: 1;
      }

      #map{
        filter: grayscale(1);
      }

      .site-footer {
        padding: 25px 0;
      }

      .footer-content {
        display: flex;
        flex-direction: column;
        gap: 25px;
      }

      .footer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-direction: row;
        gap: 25px;
      }

      .logo-footer{
        flex: 1;
        gap: 14px;
        flex-direction: row;
        display: flex;
        align-items: center;
      }

      .logoImg-footer img{
        width: 55px;
      }

      .logoTitle-footer h2{
        transition: 0.3s ease;
        color: #fff;
        font-size: clamp(18px, 4vw, 22px);
        margin: 0;
      }

      .logoTitle-footer h2:hover{
        opacity: 0.5;
      }

      .contact-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .contact-info a {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 14px;
        transition: 0.3s ease;
      }

      .contact-info a h5{
        word-break: break-all;
        flex: 1;
        font-weight: normal;
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .contact-info a svg{
        fill: #009500;
        width: 22px;
        height: 22px;
      }

      .contact-info a:hover {
        opacity: 0.5;
      }

      .policy-links {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .policy-links a {
        transition: 0.3s ease;
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .policy-links a:hover {
        opacity: 0.5;
      }

      .footer-content p {
        border-top: 0.2px solid #ffffffb3;
        padding: 0;
        padding-top: 25px;
        text-align: center;
        color: #fff;
        font-size: clamp(16px, 4vw, 18px);
      }

      .fl-col{
        display: flex;
        flex-direction: column-reverse;
      }

      @media (max-width: 991px) {
        .navigation{
          display: none;
        }

        .header{
          justify-content: center;
        }

        .stats{
          align-items: unset;
          text-align: center;
          flex-direction: column;
          gap: 68px;
        }

        .our-service_box{
          grid-template-columns: repeat(2, 1fr);
        }

        .fields-form{
          width: 100%;
        }

        .tarif{
          grid-template-columns: repeat(1, 1fr);
        }
      }

      @media (max-width: 767px) {
        .stats-box{
          grid-template-columns: repeat(1, 1fr);
        }

        .aboutus-img{
          display: none;
        }

        .our-service_box{
          grid-template-columns: repeat(1, 1fr);
        }

        .article-block-image{
          margin: 0;
          margin-bottom: 35px;
          width: 100%;
        }

        .footer-header{
          align-items: unset;
          flex-direction: column;
        }
      }
    </style>

    
  </head>

  <body>

    

    <div class="header-lay transaction__boxjk">
      <div class="main-container">
        <div class="header">
          <a class="logo" href="./">
            <div class="logoImg"><img src="logo2.png" alt="" /></div>
            <div class="logoTitle"><h2>Herbalicioushoot</h2></div>
          </a>
          <div class="navigation">
            <a href="./" class="nav-link">Home</a>
            <a href="./#aboutus" class="nav-link">About us</a>
            <a href="./#service" class="nav-link">Our Services</a>
            <a href="./#comments" class="nav-link">Comments</a>
            
          </div>
        </div>
      </div>
    </div>

    <div class="main-container">
      <div class="header-hero">
        <h1>Eat consciously and healthily with us</h1>

        <div class="banner__scroll-down">
          <a href="./#statistics">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16"
              height="16"
              fill="currentColor"
              class="banner__scroll-icon"
              viewBox="0 0 16 16"
            >
              <path
                fill-rule="evenodd"
                d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"
              />
            </svg>
          </a>
        </div>
      </div>
    </div>

    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-inventory__tooltipmn{
		margin: 0px;
		padding: 0px;
		font-family: 'Kumbh Sans', sans-serif;
		width: 100%;
		font-size: 18px;
		padding: 332px 0px;
	}
	.bodyClass1-inventory__tooltipmn{
		background: #ffffff;
		color: #ffffff;
	}
	.bodyClass2-inventory__tooltipmn{
		background: #eeeeee;
		color: #fff;
	}
	.bodyClass3-inventory__tooltipmn{
		background: #fff;
		color: #111;
	}
	.wrapage-block-inventory__tooltipmn{
		background-size: 100%;
		width: 100%;
	}
	.box_main-inventory__tooltipmn{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-inventory__tooltipmn h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-inventory__tooltipmn p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-inventory__tooltipmn{
		text-align: start;
	}
	.mainBlock-inventory__tooltipmn ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-inventory__tooltipmn ul>li span{
		font-weight: bold;
	}
	.mainBlock-inventory__tooltipmn{
		max-width: 838px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-inventory__tooltipmn .cBlock-inventory__tooltipmn{
		text-align: start;
	}

	.bodyClass3-inventory__tooltipmn .mainBlock-inventory__tooltipmn{
		background: none;
		border-top: 2px dotted #eeeeee;
		border-bottom: 2px dotted #eeeeee;
	}
	.bodyClass2-inventory__tooltipmn .mainBlock-inventory__tooltipmn{
		background: #1B262C;
		color: #fff !important;
		box-shadow: 0px 0px 20px #1B262C;
	}
	.bodyClass2-inventory__tooltipmn .mainBlock-inventory__tooltipmn p{
		color: #fff !important;
	}
	.bodyClass1-inventory__tooltipmn .mainBlock-inventory__tooltipmn{
		background: #B43818;
		color: #ffffff;
		border-left: 5px solid #342056;
	}
	.bodyClass1-inventory__tooltipmn .mainBlock-inventory__tooltipmn p{
		color: #ffffff !important;
	}
	.order-inventory__tooltipmn{
		font-size: 21px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-inventory__tooltipmn p{
			padding: 0px 15px;
		  }
		  .box_main-inventory__tooltipmn h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-inventory__tooltipmn{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-inventory__tooltipmn{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-inventory__tooltipmn" id="mainWrapp-inventory__tooltipmn">


	<div class="wrapage-block-inventory__tooltipmn">
		<div class="box_main-inventory__tooltipmn">
			<div class="mainBlock-inventory__tooltipmn">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-inventory__tooltipmn">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>




    <div class="site-footer filter--cardtu">
      <div class="main-container">
        <div class="footer-content">
          <div class="footer-header">
            <a class="logo-footer" href="./">
              <div class="logoImg-footer"><img src="logo2.png" alt="" /></div>
              <div class="logoTitle-footer"><h2>Herbalicioushoot</h2></div>
            </a>
            <div class="policy-links">
              <a href="privacyPolicy.html">Privacy policy</a>
              <a href="terms-of-service.html">Terms & Conditions</a>
              <a href="disclaimer.html">Disclaimer</a>
            </div>
            
          </div>
          <p>&#169; 2026 Herbalicioushoot</p>
        </div>
      </div>
    </div>

    

</body>
</html>
