<aside class="main-sidebar sidebar-grey-primary elevation-4" style="background-color: #D3D3D3">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
        <img src="dist/img/logod.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-2" style="opacity: .8">
        <span class="brand-text font-weight-light"><span style="color:#000000;text-align:center;">BUY IT!</span></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
 <div class="user-panel mt-3 pb-3 mb-3 d-flex">
   <div class="image">
                <img src="dist\img\m.jpg" class="img-circle  elevation-1" style="width:50px" alt="User Image">
            </div>
        <div class="info">
          <a href="#" class="d-block">
		  <?=  $_SESSION['name'] ?>
		  </a>
         </div>
        </div>



        <!-- Sidebar Menu -->

    <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    <li class="nav-item  ">
     <a href="#" class="nav-link active">
        <i class="nav-icon fas fa-home"></i>
       <p>
         Dashboard
       </p>
     </a>
    </li>
  <?php
    if ($_SESSION['level'] == 'admin') 
	{
   ?>
    <li class="nav-item menu-open">
      <a href="#" class="nav-link ">
       <i class="nav-icon ">
	   <img src=".\dist\img\m.png" alt="no"custom icon width="20px" height="20px">
	   </i>
      <p>
       <span style="color:#000000;text-align:center;">Menu</span>
        <i class="right fas fa-angle-left"></i>
      </p>
     </a>
     <ul class="nav nav-treeview">
     <li class="nav-item">
      <a href="./dept.php" class="nav-link ">
        <i class="nav-icon">
		<img src=".\dist\img\s.png" alt="no"custom icon width="20px" height="20px"></i>
        <p><span style="color:#000000;text-align:center;">Stock Details</span></p>
      </a>
     </li>
	 <li class="nav-item">
       <a href="./stureg.php" class="nav-link ">
         <i class="nav-icon">
		 <img src=".\dist\img\e.png" alt="no"custom icon width="20px" height="20px">
		 </i>
         <p><span style="color:#000000;text-align:center;">Employee Details</span></p>
      </a>
     </li>
     <li class="nav-item">
      <a href="./course.php" class="nav-link ">
        <i class="nav-icon">
		<img src=".\dist\img\b.png" alt="no"custom icon width="20px" height="20px">
		</i>
        <p><span style="color:#000000;text-align:center;">Branch Details</span></p>
     </a>
     </li>                 
   </ul>
   </li>
   <?php 
   } 
   ?>
   <?php
    if ($_SESSION['level'] == 'user') 
	{
   ?>
    <li class="nav-item menu-open">
      <a href="#" class="nav-link ">
       <i class="nav-icon fas fa-database"></i>
      <p>
        <span style="color:#000000;text-align:center;">Employee Catalogue</span>
        <i class="right fas fa-angle-left"></i>
      </p>
     </a>
     <ul class="nav nav-treeview">
     <li class="nav-item">
      <a href="./deptreport.php" class="nav-link ">
        <i class="nav-icon">
		<img src=".\dist\img\dr.png" alt="no"custom icon width="20px" height="20px"></i>
        <p><span style="color:#000000;text-align:center;">Daily Report</span></p>
      </a>
     </li>
	 <li class="nav-item">
       <a href="./stureport.php" class="nav-link ">
         <i class=" nav-icon">
		 <img src=".\dist\img\bi.png" alt="no"custom icon width="20px" height="20px"></i>
         <p><span style="color:#000000;text-align:center;">Customer Bill</span></p>
      </a>
     </li>
     <li class="nav-item">
      <a href="./coursereport.php" class="nav-link ">
        <i class=" nav-icon">
		<img src=".\dist\img\s.png" alt="no"custom icon width="20px" height="20px"></i>
        <p><span style="color:#000000;text-align:center;">Stock Arrivals</span></p>
     </a>
     </li>                 
   </ul>
   </li>
   <?php 
   } 
   ?>
   <li class="nav-item">
     <a href="#" class="nav-link">
                        <i class="nav-icon far fa-plus-square"></i>
                        <p>
                            <span style="color:#000000;text-align:center;">Extras</span>
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Login & Register v1
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="pages/examples/login.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Login v1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/register.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Register v1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/forgot-password.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Forgot Password v1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/recover-password.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Recover Password v1</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Login & Register v2
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="pages/examples/login-v2.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Login v2</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/register-v2.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Register v2</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/forgot-password-v2.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Forgot Password v2</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="pages/examples/recover-password-v2.html" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Recover Password v2</p>
                                    </a>
                                </li>
                            </ul>



                        </li>

                    </ul>
                </li>
 <li class="nav-item  ">
   <a href="./include/logout.php" class="nav-link bg-red">
 <i class="nav-icon">
 <img src=".\dist\img\lt.png" alt="no"custom icon width="20px" height="20px"></i>
   <p>
    <span style="color:#000000;text-align:center;">Log out</span>
    </p>
     </a>
</li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>