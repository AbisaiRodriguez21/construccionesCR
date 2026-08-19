<?= $this->include('partials/html') ?>

<head>
    <?php echo view("partials/title-meta", array('title' => 'Rizz')) ?>

    <link href="/libs/tobii/css/tobii.min.css" rel="stylesheet" type="text/css" />

    <?= $this->include('partials/head-css') ?>
</head>

<body>
    <!-- Top Bar Start -->
    <?= $this->include('partials/topbar') ?>
    <!-- Top Bar End -->
    <!-- leftbar-tab-menu -->
    <?= $this->include('partials/startbar') ?>
    <!-- end leftbar-tab-menu-->


    <div class="page-wrapper">

        <!-- Page Content-->
        <div class="page-content">
            <div class="container-xxl">

                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="card-title">Gallery</h4>
                                    </div><!--end col-->
                                </div> <!--end row-->
                            </div><!--end card-header-->
                            <div class="card-body pt-0">
                                <div id="grid" class="row g-0">
                                    <div class="col-md-4 col-lg-3 picture-item">
                                        <a href="/images/extra/card/img-1.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-1.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item picture-item--overlay">
                                        <a href="/images/extra/card/img-2.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-2.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item">
                                        <a href="/images/extra/card/img-3.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-3.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item picture-item--h2">
                                        <a href="/images/extra/card/img-4.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-4.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item">
                                        <a href="/images/extra/card/img-5.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-5.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item picture-item--overlay">
                                        <a href="/images/extra/card/img-6.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-6.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item picture-item--h2">
                                        <a href="/images/extra/card/img-2.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-2.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-3 picture-item picture-item--h2">
                                        <a href="/images/extra/card/img-1.jpg" class="lightbox">
                                            <img src="/images/extra/card/img-1.jpg" alt="" class="img-fluid" />
                                        </a>
                                    </div>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div><!-- container -->

            <!--Start Footer-->
            <?= $this->include('partials/footer') ?>
            <!--end footer-->
        </div>
        <!-- end page content -->
    </div>
    <!-- end page-wrapper -->

    <!-- Javascript  -->
    <!-- vendor js -->
    <?= $this->include('partials/vendorjs') ?>

    <script src="/libs/tobii/js/tobii.min.js"></script>
    <script src="/js/app.js"></script>
    <script>
        const tobii = new Tobii()
    </script>
</body>
<!--end body-->

</html>