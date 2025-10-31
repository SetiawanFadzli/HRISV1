<?php
	$con = new hris();
	
	$modulename=array(1 => "organization", "employee", "attendance", "payroll", "benefit","equipment", "notification", "admin", 
						   "maintenance","settings");
						
?>
<div class="app-main">
                <div class="app-sidebar sidebar-shadow">
                    <div class="app-header__logo">
                        <div class="logo-src"></div>
                        <div class="header__pane ml-auto">
                            <div>
                                <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                                    <span class="hamburger-box">
                                        <span class="hamburger-inner"></span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="app-header__mobile-menu">
                        <div>
                            <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                                <span class="hamburger-box">
                                    <span class="hamburger-inner"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="app-header__menu">
                        <span>
                            <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                                <span class="btn-icon-wrapper">
                                    <i class="fa fa-ellipsis-v fa-w-6"></i>
                                </span>
                            </button>
                        </span>
                    </div>    
					
					<div class="scrollbar-sidebar">
                        <div class="app-sidebar__inner">
                            <ul class="vertical-nav-menu">
								<?php
									for($j=1;$j<=count($modulename);$j++){
										
								?>
                                <li class="app-sidebar__heading"><?php echo $modulename[$j];?></li>									
									<?php
										$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
										$dataemp = $con->loadgrpmenuaccessa($username);	
										$datae=$dataemp[1];
										$cdatae = $dataemp[2]; 
										if(empty($datae[0]['grpmenuaccessa'])) $thisuser=trim(getMyCookies('keico_username')); else $thisuser=$datae[0]['grpmenuaccessa'];
										
										
									
										$tbsec=$con->loadtbsecmenulista('2main',$modulename[$j]);
										$datasec=$tbsec[1];
										foreach ($datasec as $key) {											
											$cc=$con->loadtbsecmenuaccessa($modulename[$j],$key['mainmenu'],$thisuser);																						
											if ($cc[2]>0){													
											?>
											<li>
												<a href="#">
													<i class="metismenu-icon pe-7s-diamond"></i>
													<?php echo $key['mainmenu'];?>
													<i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
												</a>
												
											
											
												<ul>
												<?php
												foreach ($cc[1] as $menu) {
												?>
													<li>														
														<a href="openform.php?menulist=<?php echo $menu['valuemenu'];?>">
															<i class="metismenu-icon pe-7s-eyedropper">
															</i><?php echo $menu['submenu'];?>
														</a>														
													</li>
												
												<?php
												}
												?>
												</ul>
												<?php
											}
											?>
											</li>
											<?php
										}	
									?>
								
                                
									
									<?php
									}
								
									?>
                            </ul>
                        </div>
                    </div>
                </div> 