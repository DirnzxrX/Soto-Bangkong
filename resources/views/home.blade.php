@extends('layouts.app')

@section('content')

    <div id="intro">
        <div id="topSlide">
            <div id="slides">
                <ul class="slides-container">
                    <li>
                        <div class="raster"></div>
                        <div class="container"></div>
                        <div style="background-image: url('{{ asset('assets/images/bg/7.jpg') }}');" class="slides-big-img"></div>
                    </li>
                    <li>
                        <div class="raster"></div>
                        <div class="container"></div>
                        <div style="background-image: url('{{ asset('assets/images/bg/7.jpg') }}');" class="slides-big-img"></div>
                    </li>
                    <li>
                        <div class="raster"></div>
                        <div class="container "></div>
                        <div style="background-image: url('{{ asset('assets/images/bg/7.jpg') }}');" class="slides-big-img"></div>
                    </li>
                </ul>
                <div class="slides-navigation">
                  <a href="#" class="prev"><i class="fa fa-long-arrow-left fa-2x"></i></a>
                  <a href="#" class="next"><i class="fa fa-long-arrow-right fa-2x"></i></a>
                </div>
            </div>
            <a href="#about" class="start transition"><i class="fa fa-angle-down"></i></a>
        </div> 
    </div>
    <div id="about" class="sections">
        <div class="content" style="background-color: #fff7ca; padding-bottom: 100px">
            <div class="container">
                <h3 class="title" style="text-align: right; margin-right: 50px;">About Us //</h3>
                <br>
                <div class="row">
                    <div class="col-md-4">
                        <img src="{{ asset('assets/images/sotobangkongjakarta.jpg') }}" style="width: 100%; float: left;">
                    </div>
                    <div class="col-md-8">
                        <p style="padding: 0px">Soto Bangkong berdiri sejak tahun 1950. Pemilik soto ini bernama H. Soleh Soekarno. Awalnya soto ini dijajakan dengan menggunakan angkring bambu yang dipikul dengan berjalan kaki. Lebih dari 60 tahun Pak Soleh merintis usaha Soto Bangkong hingga saat ini.</p>
                        <p style="padding: 0px">Dulunya Pak Soleh, pemilik Soto Bangkong biasa mangkal di pojokan samping Pos Polisi Jl. Brigjen Katamso Semarang. Dengan ketekunannya si pemilik tersebut mampu membuat kios kecil sebagai tempat untuk berjualan.</p>
                        <p style="padding: 0px">Soto Bangkong kami yang melegenda ini memiliki kuah yang khas yaitu bening agak kecoklatan. Satu porsi Soto Bangkong berisi suiran daging ayam, irisan tomat, bihun, tauge, taburan bawang putih dan merah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="menu" class="sections">
        <div class="content" style="background-color: #ffffff; padding-bottom: 80px; padding-top: 80px;">
            <div class="container">
                <h3 class="title" style="text-align: left; margin-left: 50px;">// Daftar Menu Kami</h3>
                <br><br>
                <div class="row" style="padding: 0 50px;">
                    <div class="col-md-6">
                        <h4 style="font-weight: bold; margin-bottom: 20px; color: #333; border-bottom: 2px solid #ffcc00; display: inline-block;">Makanan Spesial</h4>
                        <ul style="list-style: none; padding: 0; line-height: 2.5; font-size: 16px;">
                            <li><strong>Soto Bangkong Campur</strong> <span style="float:right;">Rp 25.000</span></li>
                            <li><strong>Soto Bangkong Pisah</strong> <span style="float:right;">Rp 30.000</span></li>
                            <li><strong>Sate Ayam Kampung</strong> <span style="float:right;">Rp 6.000 / tusuk</span></li>
                            <li><strong>Sate Kerang & Puyuh</strong> <span style="float:right;">Rp 5.000 / tusuk</span></li>
                            <li><strong>Perkedel Kentang</strong> <span style="float:right;">Rp 4.000 / pcs</span></li>
                            <li><strong>Tempe Goreng Garing</strong> <span style="float:right;">Rp 3.000 / pcs</span></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h4 style="font-weight: bold; margin-bottom: 20px; color: #333; border-bottom: 2px solid #ffcc00; display: inline-block;">Minuman Segar</h4>
                        <ul style="list-style: none; padding: 0; line-height: 2.5; font-size: 16px;">
                            <li><strong>Teh Panas / Es Teh</strong> <span style="float:right;">Rp 5.000</span></li>
                            <li><strong>Jeruk Panas / Es Jeruk</strong> <span style="float:right;">Rp 12.000</span></li>
                            <li><strong>Es Kopi Susu</strong> <span style="float:right;">Rp 15.000</span></li>
                            <li><strong>Es Kelapa Muda</strong> <span style="float:right;">Rp 15.000</span></li>
                            <li><strong>Air Mineral</strong> <span style="float:right;">Rp 5.000</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="services" class="sections">
        <div class="content" style="padding-top: -15px">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <img src="{{ asset('assets/images/bg/service.jpg') }}" style="width: 100%; float: left; padding-bottom: 15px">
                    </div>
                    <div class="service-content col-md-8">
                        <h3 class="title" style="text-align: right; margin-right: 50px;">Our Services //</h3>
                        <br>
                        <h3 style="font-weight: bold; text-align: right; margin-right: 50px;">Kami menerima pesanan catering</h3>
                        <p style="text-align: right;">
                            <ul style="padding-right: 40px; list-style: none;">
                                <li>Buka Puasa Bersama</li>
                                <li>Syukuran</li>
                                <li>Rapat</li>
                                <li>Acara Kantor</li>
                                <li>Ulang Tahun</li>
                                <li>Pernikahan</li>
                                <li>Dan lain - Lain</li>
                            </ul>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="outlet" class="sections">
        <div class="content" style="background-color: #f9f9f9; padding-bottom: 80px; padding-top: 80px;">
            <div class="container">
                <h3 class="title" style="text-align: right; margin-right: 50px;">Cabang Outlet //</h3>
                <br><br>
                <div class="row" style="padding: 0 50px;">
                    <div class="col-md-4" style="margin-bottom: 30px;">
                        <i class="fa fa-map-marker fa-3x" style="color: #ffcc00; margin-bottom: 15px;"></i>
                        <h4 style="font-weight: bold;">Pakubuwono (Pusat)</h4>
                        <p style="line-height: 1.8;">Jl. Pakubuwono VI No.39, Kebayoran Baru, Jakarta Selatan<br>
                        <strong><i class="fa fa-clock-o"></i> 07.30 - 21.00 WIB</strong></p>
                    </div>
                    <div class="col-md-4" style="margin-bottom: 30px;">
                        <i class="fa fa-map-marker fa-3x" style="color: #ffcc00; margin-bottom: 15px;"></i>
                        <h4 style="font-weight: bold;">Menteng</h4>
                        <p style="line-height: 1.8;">Jl. HOS. Cokroaminoto No.78, Menteng, Jakarta Pusat<br>
                        <strong><i class="fa fa-clock-o"></i> 08.00 - 21.30 WIB</strong></p>
                    </div>
                    <div class="col-md-4" style="margin-bottom: 30px;">
                        <i class="fa fa-map-marker fa-3x" style="color: #ffcc00; margin-bottom: 15px;"></i>
                        <h4 style="font-weight: bold;">Bintaro</h4>
                        <p style="line-height: 1.8;">Bintaro Jaya Sektor 7, Pondok Jaya, Tangerang Selatan<br>
                        <strong><i class="fa fa-clock-o"></i> 07.00 - 22.00 WIB</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="gallery" class="sections">
        <div class="content">
            <div class="container">
                <h3 class="title">// Gallery \\</h3>
                <div class="single-media">
                    <ul class="slides">
                        <li><img src="{{ asset('assets/images/sotobangkongjakarta.jpg') }}" class="respimg"></li>
                        <li><img src="{{ asset('assets/images/sotobangkongjakarta.jpg') }}" class="respimg"></li>
                        <li><img src="{{ asset('assets/images/sotobangkongjakarta.jpg') }}" class="respimg"></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div id="contacts" class="sections">
        <div class="overlay"></div>
        <div class="content">
            <div class="container">
                <h3 class="title"></h3>
                <div class="tasty paraxify" style="background-image: url('{{ asset('assets/images/back.png') }}');">
                    <div class="col-md-12">
                        <div class="contact2" style="margin-top: 45px">
                            <h3 class="title" style="text-align: left; padding-left: 20px; color: #666"> //&nbsp;&nbsp; Contact Us</h3>
                            <div class="row" style="padding-left: 50px; padding-right: 5px;">
                                <div class="col-md-4">
                                    <p style="text-align: left;"><b>Silakan Hubungi Kami</b><br>
                                        Telp : <a href="tel:+628568229000">0856 8229 000</a> <br>
                                        <a href="tel:+6281288847857">0812 888 47857 (WhatsApp)</a><br><br>
                                        Email : info@sotobangkongjakarta.com
                                    </p>
                                </div>
                                <div class="col-md-4" style="text-align:left; line-height: 30px;">
                                    <p style="text-align: left;"><b>Ikuti update terbaru kami</b><br>
                                        <ul style="list-style: none; padding:0;">
                                            <li><a href="https://www.instagram.com/sotobangkong/?hl=id" target="_blank"><i class="fa fa-instagram fa-2x"></i> @Soto Bangkong</a></li>
                                            <li><a href="https://twitter.com/SotoBangkongjkt" target="_blank"><i class="fa fa-twitter fa-2x"></i> @Soto Bangkong Jakarta</a></li>
                                            <li><a href="https://www.facebook.com/SotoBangkong/" target="_blank"><i class="fa fa-facebook fa-2x"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Soto Bangkong</a></li>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection