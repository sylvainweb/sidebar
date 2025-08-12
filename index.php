<!DOCTYPE html>
<!-- Design by Sylvain DJOUMESSI | Website : wwww.sylvaindjoumessi.com  -->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace admin</title>

    <link rel="icon" href="#" type="image/x-icon"/> 
    <!-- <link rel="icon" href="img-up/android-chrome-192x192.png" sizes="192x192" type="image/png">    -->
    
    <link rel="stylesheet" href="fontawesome-free-6.6.0/css/all.min.css" type="text/css"/>
    <link rel="stylesheet" href="bootstrap-icons-1.11.3/font/bootstrap-icons.css" type="text/css"/>
    <link rel="stylesheet" href="bootstrap-5.2.3/css/bootstrap.min.css" type="text/css"/>
    
    <link href="css/owl.carousel.min.css" rel="stylesheet" />
    <link href="css/owl.theme.default.min.css" rel="stylesheet" />

    <!-- summernote -->
    <link rel="stylesheet" href="summernote/summernote-lite.min.css"/>
    
    <link rel="stylesheet" href="css/style.css" type="text/css"/>
    <link rel="stylesheet" href="css/media-query.css" type="text/css"/>    
    

</head>
<body>


    <?php include("include/sidebar.php"); ?>


    <div class="home-section">

        
        <?php include("include/navbar.php"); ?>
        

        
        <div class="row">
            <div class="col-ms-12 col-md-12 col-lg-12">
                
                <div class="bloc-head">
                    <h3 class="title-part">Tableau de bord</h3>

                    <div class="menu-link">
                        <a href="#" class="one">Ajouter apprenant</a>
                        <a href="add-chapter.php" class="two">Ajouter Responsable</a>
                    </div>
                </div>

            </div>
        </div>
        


        
        


        <div class="row">
            <div class="col-ms-12 col-md-12 col-lg-12">

                <div class="box-number">
                    <h4>Liste des utilisateurs</h4>

                    <div class="box-data first">
                        
                        <div class="number">
                            <div class="number-body">  
                                <i class="fa fa-user"></i> <span class="quantity">50 messages</span>
                            </div>
                        </div>
                        <div class="number">
                            <div class="number-body">  
                                <i class="fa fa-envelope"></i> <span class="quantity">50 messages</span>
                            </div>
                        </div>
                        <div class="number">
                            <div class="number-body">  
                                <i class="fa fa-edit"></i> <span class="quantity">50 messages</span>
                            </div>
                        </div>
                        <div class="number">
                            <div class="number-body">  
                                <i class="fa fa-line-chart"></i> <span class="quantity">50 messages</span>
                            </div>
                        </div>
                        <div class="number">
                            <div class="number-body">  
                                <i class="fa fa-graduation-cap"></i> <span class="quantity">50 messages</span>
                            </div>
                        </div>


                    </div>
                </div>

            </div>

        </div>





        <div class="row">
            <div class="col-ms-6 col-md-6 col-lg-6">
                <div class="box-data">

                    <h4>Liste des utilisateurs</h4>

                    <div class="card">

                        <div class="card-body" style="overflow: auto;">
                            <h5 class="card-title">Tables without borders</h5>

                            <!-- Active Table -->
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Position</th>
                                        <th scope="col">Age</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Brandon Jacob</td>
                                        <td>Designer</td>
                                        <td>28</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">2</th>
                                        <td>Bridie Kessler</td>
                                        <td>Developer</td>
                                        <td>35</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">3</th>
                                        <td>Ashleigh Langosh</td>
                                        <td>Finance</td>
                                        <td>45</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">4</th>
                                        <td>Angus Grady</td>
                                        <td>HR</td>
                                        <td>34</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">5</th>
                                        <td>Raheem Lehner</td>
                                        <td>Dynamic Division Officer</td>
                                        <td>47</td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- End Tables without borders -->

                            
                            <br><br>


                            <!-- Pagination with icons -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination">
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav><!-- End Pagination with icons -->

                        </div>


                    </div>

                </div>

            </div>
            <div class="col-ms-6 col-md-6 col-lg-6">
                <div class="box-data">

                    <h4>Liste des utilisateurs</h4>

                    <div class="card">

                        <div class="card-body" style="overflow: auto;">
                            <h5 class="card-title">Tables without borders</h5>

                            <!-- Active Table -->
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Position</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Brandon Jacob</td>
                                        <td>Designer</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">2</th>
                                        <td>Bridie Kessler</td>
                                        <td>Developer</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">3</th>
                                        <td>Ashleigh Langosh</td>
                                        <td>Finance</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">4</th>
                                        <td>Angus Grady</td>
                                        <td>HR</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">5</th>
                                        <td>Raheem Lehner</td>
                                        <td>Dynamic Division Officer</td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- End Tables without borders -->

                            
                            <br><br>


                            <!-- Pagination with icons -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination">
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav><!-- End Pagination with icons -->

                        </div>


                    </div>

                </div>

            </div>

        </div>


        
        <br><br><br>



        <?php include("include/footer.php"); ?>




    
    </div>
    



    
    <script src="script/jquery.3.5.1.js"></script>
    <script src="script/popper.min.js" ></script>
    <script src="bootstrap-5.2.3/js/bootstrap.min.js"></script>    
    <!-- <script src="bootstrap/js/bootstrap.bundle.js"></script> -->

    <script src="script/script.js"></script>


    
    

    

</body>
</html>