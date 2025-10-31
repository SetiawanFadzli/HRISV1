<?php
$konprocess=mysqli_connect("localhost","root","");
mysqli_select_db($konprocess,'hr_hrms_rider');
	
	// getSystem();
								if(!isset($listarrdept)){		
									$listarrdept="";
								}
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if(!isset($depttra)){		
									$depttra="";
								}
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								// $comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
								if(!isset($comp)){
									$comp="";
								}
								if(!isset($where)){		
									$where="";
								}
				
								if (empty($rtra['empid'])){
									//$ex_comp=explode(",",$comp);
									
									// $comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}
								$query="select * from `tbempinfa`";
								$mysql=mysqli_query($konprocess,$query);
				
								while($r=mysqli_fetch_array($mysql, MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									if(!isset($r['positionid'])){
										$positions=@explode(",", $r['positionid']);
										$positionid=$positions[1];
									}else{
										$positionid="";
									}
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];

									if(!isset($bgcolor)){		
										$bgcolor="";
									}
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<!--<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">-->
											<input type="button"  class="btn_select_1" class="button_add" value="Select" name="btn_add" onClick="tes('<?php echo $n;?>');"/>
											<!--<input type="button" style="visibility:hidden" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
											<input type="button" Value="Tes"/>-->
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php //echo $r['empid'];?>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['email'];?>"/>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								}
							?>