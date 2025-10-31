<?php

require("function_file/function_convertmoney.php");
include "function_file/function_cookies.php";
require("function_file/function_terbilang.php");
require("function_file/function_crypt.php");
require("function_file/function_pass.php");
require("function_file/function_CekAccess.php");
require("function_file/function_cutoff.php");
require("common/function/phpmailer/class.phpmailer.php");
require_once("common/function/phpmailer/PHPMailerAutoload.php");
require("function_file/function_Pembulatan.php");

require_once("report/fpdf16/fpdf.php");
require_once("report/fpdf16/fpdf_protection.php");
// require('report/fpdf16/dash.php'); 

set_time_limit(0);
ini_set('memory_limit', '-1');

global $arrholiday;
global $arrOT;
global $work_day;

global $totot;
global $totrp;
global $transot;
global $transrp;
global $mealot;
global $mealrp;
global $totalrp;

$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys
$myurls = explode("/", $_SERVER["PHP_SELF"]);
$uris = explode("?", $myurls[count($myurls) - 1]);
$uri = $uris[0];

$dirpay = explode("payroll_report.php", $_SERVER['SCRIPT_FILENAME']);


$username = getMyCookies('keico_username');
$empid = str_replace("*", "", $_GET['empid']);
$deptid = str_replace("*", "", $_GET['deptid']);

$email = $_GET['email'];


//echo "dept ".$_GET['deptid'];
//exit;
$titleid = str_replace("*", "", $_GET['titleid']);
$companyids = $_GET["companyid"];
$category = $_GET["category"];
$periode = $_GET["periode"];
$process = $_GET['process'];
$from_month = $_GET["from_month"];
$from_years = $_GET['from_years'];
$grpreport = $_GET['grpreport'];
$cc = $_GET["cc"];
$shfilter = $_GET['shfilter'];

if ($process == 1) { // Process = Salary
    $processpay = "sly";
} else if ($process == 2) { // Process = THR
    $processpay = "thr";
} else if ($process == 3) { // Process = Bonus
    $processpay = "bns";
} else if ($process == 4) { // Process = Overtime
    $processpay = "ovr";
}

GetCuttOFF($from_years, $from_month, $process, $category, $cc);
$datepicker = $cut1; //date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
$datepicker2 = $cut2; //date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));


list($Y1, $M1, $D1) = explode("-", $datepicker);
list($Y2, $M2, $D2) = explode("-", $datepicker2);

setMyCookies("deptidpay", $deptid);
setMyCookies("titleidpay", $titleid);
setMyCookies("date_payslip", $datepicker2);
setMyCookies("categorypay", $category);

$arrmnth = array(1 => "Januari", "Febuari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
$mnth = $_GET['from_month'];

if ($empid != "") {
    $myemp = " and b.`empid`='$empid'";
}
if ($deptid != "") {
    $mydept = " and b.`deptid` like'%$deptid%'";
}
/*if ($titleid != "") {
    $mytitle = " and b.`titleid`='$titleid'";
}*/

$cekcompany = 0;
$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys


$query = "SELECT * FROM `tbpayprocessa` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
			a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2'";
//$query .= " AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active') ";
$query .= " AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active') and b.`empcatid`='$category'";



if (!empty($companyids)) $query .= " AND b.`companyid`='$companyids'";
if ($email == 'yes') {
    $query .= " AND b.`email`<>''";
}
$query .= $myemp . $mydept . $mytitle;

// echo "awal ".$query."<br>";die;
$div_cutt = explode(",", $cuttoff_divisionid);
$sqlRr = "";
for ($jj = 0; $jj <= count($div_cutt) - 1; $jj++) {
    if ($jj > 0) {
        $sqlRr .= " or ";
    }
    $sqlRr .= "b.`divisionid` like '%" . $div_cutt[$jj] . "%'";
}
$query .= " and (" . $sqlRr . ")";
$querygrpby = $query . " group by b.`divisionid`";
$querydetail = $query;



//$query.=" ORDER BY b.`deptid`,b.`firstname`";
$GT_totalot = 0;
$GT_valueot = 0;
$GT_daytransport = 0;
$GT_valuetransport = 0;
$GT_daymeal = 0;
$GT_total = 0;
$GT_valuemeal = 0;

$deptidfilter = "";
//echo "137 ".$querygrpby . "<br>";//die;
$sql1 = sql_query($querygrpby);
$r1 = sql_fetch_array($sql1, MYSQLI_ASSOC);
if ($r1['empid'] == "") {
    echo "<strong>No Record's Found !!</strong>";
} else {

    $ordpage = 0;
    if ($email == "") {
        $pdf = new FPDF('P', 'mm', 'A4');
    }
    if ($shfilter == 1) {
        $pdf->AddPage();
    }


    $sql1 = sql_query($querygrpby);
    while ($r1 = sql_fetch_array($sql1, MYSQLI_ASSOC)) {
        $div_detail = $r1['divisionid'];
        //buat looping per divisi
        $querydetail1 = $querydetail . " and b.`divisionid`='" . $r1['divisionid'] . "' order by b.`deptid`,b.`firstname`";        
        //echo "158 ".$querydetail1 . "<br>";//die;
        $sql = sql_query($querydetail1);
        while ($r = sql_fetch_array($sql, MYSQLI_ASSOC)) {
            //untuk memfilter jika datanya kosong gak usah ditampilkan
            $sql2 = "select * from tbpayprocessa_phl where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";            
            //echo "cek ".$sql2."<br><br>";die;
            $sqlc2 = sql_query($sql2);
            $rc2 = sql_fetch_array($sqlc2, MYSQLI_ASSOC);
            //end filter
            //echo "sad ".$rc2['jml_hari']."!='0' || ".$rc2['jml_waktu']."!='0'<br>";die;
            if ($rc2['jml_hari']!='0' || $rc2['jml_waktu']!='0'){
                $namecompany = "";
                $empid = $r['empid'];

                $positionid = $r['positionid'];
                if ($deptidfilter != $r['deptid']) {
                    if ($shfilter == "2") {
                        $buatbaru = 1;
                    }
                    $noUrut = 1;
                } else {
                    if ($shfilter == "2") {
                        $buatbaru = 0;
                    }
                    $noUrut++;
                }

                if ($cekcompany != 0) {
                    $companys = (!empty($r['companyid'])) ? $r['companyid'] : "";
                    $company = @explode(",", $companys);
                    if (!empty($company[1])) {
                        $namecompany = strtoupper($company[1]);
                    }
                } else {
                    $companys = $r['companyid'];
                    $company = @explode(",", $companys);
                    if (!empty($company[1])) {
                        $namecompany = strtoupper($company[1]);
                    }
                }

                $query = "SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";
                $mysql = sql_query($query);
                $dr = sql_fetch_array($mysql, MYSQLI_ASSOC);
                if ($r) {
                    $vslry = $dr['viewsalary'];
                } else {
                    $vslry = "u";
                }

                $query = "SELECT * FROM `tbsecdenyviewa` a INNER JOIN `tbsecusernamea` b ON a.`grpdenyviewa` = b.`grpdenyviewa`
                            WHERE a.`empid`='$r[empid]' AND b.`username` = '$username' AND b.`viewsalary`='c'";
                $mysql = sql_query($query);
                $data = sql_fetch_array($mysql, MYSQLI_ASSOC);
                $num = sql_num_rows($mysql);

                if (strtolower($vslry) == "c") {
                    if ($num > 0) {
                        if (($data['empid'] == $r['empid']) && strtolower($username) != "admin")
                            $vslry = "c";
                        else
                            $vslry = "u";
                    } else {
                        $vslry = "c";
                    }
                }

                //baca groupnya			
                if (strtolower($username) == "admin") $viewgroup = "c";

                if ($grpreport != "") {
                    $str = "select * from `tbempinfa` where `empid` = '$r[empid]'";
                    $mys = sql_query($str);
                    $f = sql_fetch_array($mys, MYSQLI_ASSOC);
                    if (strtolower($f['grpreport']) == $username)
                        $viewgroup = "c";
                    else
                        $viewgroup = "u";
                } else {
                    $viewgroup = "c";
                }

                if (strtolower(getMyCookies("keico_username")) == "everyone" && getMyCookies("keico_empid") == $r["empid"]) {
                    $viewgroup = "c";
                    $vslry = "c";
                }

                $mysql = sql_query("select * from `tbempinfa` where empid='" . $r['empid'] . "'");
                $row = sql_fetch_array($mysql, MYSQLI_ASSOC);
                $paygroup = $row['paygrpid'];
                $otid = $row['otid'];
                $gp = $row['astekcalc'];
                $gaji = decrypt($row['salary']);
                $empcatid = $row['empcatid'];
                $empgrade = $row['empgrade'];
                $idmoneys = explode(",", $row['currid']);
                $idmoney = $idmoneys[0];

                $ynarr = $LVL[$row["paygrpid"]]["ynarr"];

                $idmoneyter = $idmoneys[1];

                //sgl rp nya dihilangkan saja
                if ($shfilter == "2") {
                    if ($buatbaru == 1) {
                        tot();
                        $pdf->AddPage();
                        $totot = 0;
                        $totrp = 0;
                        $transot = 0;
                        $transrp = 0;
                        $mealot = 0;
                        $mealrp = 0;
                        $totalrp = 0;
                    } else {
                        if ($noUrut % 40 == 0) {
                            $pdf->AddPage();
                        }
                    }
                }
                // Kosongkan Array pada data kolom
                for ($i = 0; $i < 50; $i++) {
                    $kolomA1[$i] = "";
                    $kolomA2[$i] = "0";
                    $kolomB1[$i] = "";
                    $kolomB2[$i] = "";
                }
                if ($vslry == "c" && $viewgroup == "c") {
                    $ordpage++;
                    cetak();
                }
                $deptidfilter = $r['deptid'];
            }
           
        }
    }
    //exit;
    //tot();
    /// Grand_tot();
    if ($email == '') {

        $pdf->Output();
        $pdf->Close();
    }
}

function cetak()
{
    global $username;
    global $pdf;
    global $r;
    global $kolomA1;
    global $kolomB1;
    global $kolomC1;
    global $kolomA2;
    global $kolomB2;
    global $kolomC2;
    global $ttlA;
    global $ttlB;
    global $ttlC;
    global $ttlAB;
    global $namecompany;
    global $ordpage;
    global $idmoney;
    global $idmoneyter;
    global $ttlter;
    global $datepicker;
    global $datepicker2;
    global $empid;
    global $category;
    global $paygroup;
    global $gp;
    global $otid;
    global $vslry;
    global $arrholiday;
    global $work_day;
    global $gaji;
    global $empcatid;
    global $empgrade;
    global $companyids;
    global $ttlAB_1;
    global $simbol;
    global $cut1;
    global $cut2;
    global $from_years;
    global $process;
    global $advisorSign;
    global $advisorName;
    global $rapel;
    global $iurantht;
    global $bpjsTK;
    global $bpjsT37;
    global $mnth;
    global $arrmnth;
    global $positionid;
    global $TRA;
    global $TRB;
    global $email;
    global $simbol;
    global $kursvalue;
    global $noUrut;
    global $buatbaru;
    global $shfilter;
    global $totot;
    global $totrp;
    global $transot;
    global $transrp;
    global $mealot;
    global $mealrp;
    global $totalrp;
    global $GT_totalot;
    global $GT_valueot;
    global $GT_daytransport;
    global $GT_valuetransport;
    global $GT_daymeal;
    global $GT_total;
    global $GT_valuemeal;
    global $div_detail;

    $gtotal_bjabatan = 0;

    $datenow = $r['datetl'];
    $yearfr = substr($r['datefr'], 0, 4);
    $dept = explode(",", $r['deptid']);
    $ttl = explode(",", $r['titleid']);
    $empst = explode(",", $r['empsts']);
    $tax = explode(",", $r['maritalsts']);

    $w = 145;
    if ($buatbaru == 1 or $shfilter == 1) {
        $judul = "SALARY RECEIVE";
        $terima = "SALARY";
        $iuran = "IURAN";
        $potongan = "DEDUCTION";
        $pdf->SetFont('Arial', 'B', '7');
        // Garis
        $pdf->SetMargins(35, 10);
        $pdf->Cell(0, 3, "", 0, 1, 'L');
        $pdf->Cell(0, 5, "", 0, 1, 'L');
        $pdf->SetLineWidth(0.25);
        $pdf->Cell(0, 3, "", 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', '10');
        list($codec, $namac) = explode(",", $companyids);
        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(10, 5, "REKAPITULASI UPAH KARYAWAN HARIAN LEPAS & ORIENTASI", '0', 0, 'L', false);
        $pdf->Ln();
        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(10, 8, "PERIODE : " . date("d M y", strtotime($r['datefr'])) . " s/d " . date("d M y", strtotime($r['datetl'])), '0', 0, 'L', false);
        $pdf->SetFont('Arial', '', '8');
        $pdf->Ln();
        $pdf->SetFont('Arial', '', '5');
        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
        $pdf->Cell(7, 3, "", 'TR', 0, 'L', false);
        $pdf->Cell(13, 3, "", 'TR', 0, 'R', false);
        $pdf->Cell(25, 3, "", 'TR', 0, 'R', false);

        $pdf->Cell(72, 3, "JUMLAH_KERJA", 'TR', 0, 'C', false);
        //$pdf->Cell(35, 3, "", 'TR', 0, 'R', false);

        $pdf->Cell(50, 3, "SHIFT II/III", 'T', 0, 'C', false);
        $pdf->Cell(30, 3, "", 'TR', 0, 'R', false);

        $pdf->Ln();
        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(2, 3, "", 'L', "0", 'R', false);
        $pdf->Cell(7, 3, "NO", 'R', 0, 'C', false);
        $pdf->Cell(13, 3, "ID", 'R', 0, 'C', false);
        $pdf->Cell(25, 3, "NAMA", 'R', 0, 'C', false);
        $pdf->Cell(17, 3, "", 'TR', 0, 'C', false);
        $pdf->Cell(20, 3, "", 'TR', 0, 'R', false);
        $pdf->Cell(15, 3, "", 'TR', 0, 'C', false);
        $pdf->Cell(20, 3, "", 'TR', 0, 'C', false);

        $pdf->Cell(30, 3, "JUMLAH_HARI", 'TR', 0, 'C', false);
        $pdf->Cell(30, 3, "(Rp.)", 'TR', 0, 'C', false);
        $pdf->Cell(20, 3, "TOTAL", 'R', 0, 'C', false);
        $pdf->Ln();

        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
        $pdf->Cell(7, 3, "", 'B', 0, 'C', false);
        $pdf->Cell(13, 3, "", 'LBR', 0, 'C', false);
        $pdf->Cell(25, 3, "", 'BR', 0, 'C', false);

        $pdf->Cell(17, 3, "HARI", 'BR', 0, 'C', false);
        $pdf->Cell(20, 3, "(Rp.)", 'BR', 0, 'C', false);
        $pdf->Cell(15, 3, "WAKTU", 'BR', 0, 'C', false);
        $pdf->Cell(20, 3, "(Rp.)", 'BR', 0, 'C', false);


        $pdf->Cell(15, 3, "SHIFT II", 'TBR', 0, 'C', false);
        $pdf->Cell(15, 3, "SHIFT III", 'TBR', 0, 'C', false);
        $pdf->Cell(15, 3, "SHIFT II", 'TBR', 0, 'C', false);
        $pdf->Cell(15, 3, "SHIFT III", 'TBR', 0, 'C', false);
        $pdf->Cell(20, 3, "", 'BR', 0, 'C', false);
        $pdf->Ln();

        list($dpid, $dpname) = explode(",", $r['deptid']);
        list($kodediv, $namadiv) = explode(",", $div_detail);
        $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
        $pdf->Cell(2, 3, "", '0', "0", 'R', false);
        $pdf->Cell(13, 3, "(" . $namadiv . ") " . $dpname, '0', 0, 'L', false);
        $pdf->Cell(13, 3, "", '0', 0, 'C', false);
        $pdf->Cell(30, 3, "", '0', 0, 'C', false);
        $pdf->Cell(20, 3, "", '0', 0, 'C', false);
        $pdf->Cell(20, 3, "", '0', 0, 'C', false);
        $pdf->Cell(15, 3, "", '0', 0, 'C', false);
        $pdf->Cell(15, 3, "", '0', 0, 'C', false);
        $pdf->Cell(15, 3, "", '0', 0, 'C', false);
        $pdf->Cell(15, 3, "", '0', 0, 'C', false);
        $pdf->Cell(35, 3, "", '0', 0, 'C', false);
        $pdf->Ln();
    }

    // $TOTAL = $r['value_ot'] + ($r['valuetransport'] * $r['day_transport']) + ($r['valuemeal'] * $r['day_meal']);

    // $TOTAL = $r['value_ot'] + $r['valuetransport']  + $r['valuemeal'];
    $TOTAL = 0;
    //number_format(floatval($value), 0, '.', ',')
    $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
    $pdf->Cell(2, 3, "", 'LBT', "0", 'R', false);
    $pdf->SetFont('Arial', '', '6');

    //isi		
    $pdf->Cell(7, 3, $noUrut, 'BT', 0, 'C', false);

    $pdf->Cell(13, 3, $r['empid'], 'LBRT', 0, 'C', false);

    $pdf->Cell(25, 3, $r['firstname'] . " " . $r['midname'] . " " . $r['lastname'], 'BRT', 0, 'L', false);
    //mendapatkan detail dari tbpayprocess_phl
    $sql = "select * from tbpayprocessa_phl where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";
    //echo $sql;die;
    $sqlc = sql_query($sql);
    $rc = sql_fetch_array($sqlc, MYSQLI_ASSOC);


    $pdf->Cell(17, 3, $rc['jml_hari'], 'BRT', 0, 'C', false);
    $salaryperday = $rc['amount_hari'];
    //$salaryperday = $rc['jml_hari'] * $rc['salaryperday'];
    /*$salaryperday='';
    if ($rc['jml_hari']<>'0'){
        $salaryperday = $rc['ammount_grand_sal'];
    } */   
    $pdf->Cell(20, 3, number_format(floatval($salaryperday), 0, '.', ','), 'BRT', 0, 'R', false);

    $pdf->Cell(15, 3, $rc['jml_waktu'], 'BRT', 0, 'C', false);
    $salary = $rc['amount_waktu'];
    //$salary = $rc['jml_waktu'] * $rc['salaryperhour'];
    /*$salary='';
    if ($rc['jml_waktu']<>'0'){
        $salary = $rc['ammount_grand_sal'];
    } */       
    $pdf->Cell(20, 3, number_format(floatval($salary), 0, '.', ','), 'BRT', 0, 'C', false);


    $pdf->Cell(15, 3, $rc['jml_shift2'], 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, $rc['jml_shift3'], 'TBR', 0, 'C', false);
    $allw_shift2 = $rc['jml_shift2'] * $rc['ammount_shift2'];
    $pdf->Cell(15, 3, number_format(floatval($allw_shift2), 0, '.', ','), 'TBR', 0, 'C', false);
    $allw_shift3 = $rc['jml_shift3'] * $rc['ammount_shift3'];
    $pdf->Cell(15, 3, number_format(floatval($allw_shift3), 0, '.', ','), 'TBR', 0, 'C', false);

    $allw_shift = ($rc['jml_shift2'] * $rc['ammount_shift2']) + ($rc['jml_shift3'] * $rc['ammount_shift3']);
    $totalterima = round($salaryperday + $salary + $allw_shift + $rc['addmoney']);
    $TOTAL = pembulatanin100($totalterima);
    //$TOTAL = pembulatanin100($rc['ammount_grand_sal']);


    /*$totot += $r['totalot'];
    $pdf->Cell(20, 3, $r['totalot'], 'BRT', 0, 'C', false);
    $totrp += $r['value_ot'];
    $GT_totalot += $r['totalot'];
    $GT_valueot += $r['value_ot'];
    $TOTAL = $r['value_ot'];
    $pdf->Cell(20, 3, number_format(floatval($r['value_ot']), 0, '.', ','), 'BRT', 0, 'C', false);
    $transot += $r['day_transport'];

    $GT_daytransport += $r['day_transport'];
    $pdf->Cell(15, 3, $r['day_transport'], 'TBR', 0, 'C', false);

    if ($r['day_transport'] == "" || $r['day_transport'] == 0) {
        $transrp += 0;
        $pdf->Cell(15, 3, "0", 'TBR', 0, 'C', false);
    } else {
        $TOTAL += $r['valuetransport'];
        $transrp += $r['valuetransport'];
        $pdf->Cell(15, 3, number_format(floatval($r['valuetransport']), 0, '.', ','), 'TBR', 0, 'C', false);
        $GT_valuetransport += $r['valuetransport'];
    }

    $mealot += $r['day_meal'];
    $pdf->Cell(15, 3, $r['day_meal'], 'TBR', 0, 'C', false);
    $GT_daymeal += $r['day_meal'];
    if ($r['day_meal'] == "" || $r['day_meal'] == 0) {
        $mealrp += 0;
        $pdf->Cell(15, 3, "0", 'TBR', 0, 'C', false);
    } else {
        $TOTAL += $r['valuemeal'];
        $mealrp += $r['valuemeal'];
        $pdf->Cell(15, 3, number_format(floatval($r['valuemeal']), 0, '.', ','), 'TBR', 0, 'C', false);
        $GT_valuemeal += $r['valuemeal'];
    }
    */
    //$TOTAL = $r['value_ot'] + $r['valuetransport']  + $r['valuemeal'];
    // echo $r['empid']."--".$r['value_ot'] ."+". $r['valuetransport']  ."+". $r['valuemeal']."--".$r['day_meal'];
    // exit;
    $totalrp += $TOTAL;
    $pdf->Cell(20, 3, number_format(floatval($TOTAL), 0, '.', ','), 'TBR', 0, 'C', false);
    $GT_total += $TOTAL;

    if ($shfilter == 1) {
        // if ($buatbaru==1){
        $pdf->SetFont('Arial', '', '8');
        $pdf->Ln();

        $THP = decrypt($r['netto']);
        $pdf->Ln();
        $pdf->Cell(124, 3, "", '0', 0, 'R', false);
        $pdf->Cell(10, 3, "", '0', 0, 'R', false);
        $pdf->Cell(30, 3, " ", '0', 0, 'R', false);

        $pdf->Ln();
        $pdf->Ln();
        // $pdf->Ln();
        $pdf->Ln();
        // $pdf->Cell(4, 0, "", 1, 0, 'R', false);
        $pdf->Cell(-15, 0, "", 0, 0, 'R', false);
        $pdf->Cell(-15, 0, "", 0, 0, 'R', false);

        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
        $pdf->Cell(2, 0, "", 0, 0, 'R', false);
        $pdf->Cell(2, 0, "", 1, 0, 'R', false);
    }

    $pdf->Ln();

    if ($shfilter == 1) {
        if ($ordpage % 5 == 0) {
            $pdf->AddPage();
        }
    }
}

function pembulatanin100($uang)
{
    $ratusan = substr($uang, -2);
    if ($ratusan <= 59) {
        $akhir = $uang - $ratusan;
    } else {
        $akhir = $uang + (100 - $ratusan);
    }
    return $akhir;
}
function tot()
{
    global $pdf;
    global $totot;
    global $totrp;
    global $transot;
    global $transrp;
    global $mealot;
    global $mealrp;
    global $totalrp;

    $pdf->Ln();
    $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
    //$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);f
    //$pdf->Cell(13, 3, "", 'B', 0, 'C', false);f
    //$pdf->Cell(13, 3, "", 'LBR', 0, 'C', false)f;
    $pdf->Cell(58, 3, "Total", 'LTBR', 0, 'C', false);
    $pdf->Cell(20, 3, $totot, 'TBR', 0, 'C', false);
    $pdf->Cell(20, 3, number_format(floatval($totrp)), 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, $transot, 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, number_format(floatval($transrp)), 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, $mealot, 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, number_format(floatval($mealrp)), 'TBR', 0, 'C', false);
    $pdf->Cell(35, 3, number_format(floatval($totalrp)), '1', 0, 'C');
    $pdf->Ln();
}

function Grand_tot()
{
    global $pdf;
    global $GT_totalot;
    global $GT_valueot;
    global $GT_daytransport;
    global $GT_valuetransport;
    global $GT_daymeal;
    global $GT_valuemeal;
    global $GT_total;

    $pdf->Ln();
    $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
    //$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);f
    //$pdf->Cell(13, 3, "", 'B', 0, 'C', false);f
    //$pdf->Cell(13, 3, "", 'LBR', 0, 'C', false)f;
    $pdf->Cell(58, 3, "GRAND TOTAL", 'LTBR', 0, 'C', false);
    $pdf->Cell(20, 3, $GT_totalot, 'TBR', 0, 'C', false);
    $pdf->Cell(20, 3, number_format(floatval($GT_valueot)), 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, $GT_daytransport, 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, number_format(floatval($GT_valuetransport)), 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, $GT_daymeal, 'TBR', 0, 'C', false);
    $pdf->Cell(15, 3, number_format(floatval($GT_valuemeal)), 'TBR', 0, 'C', false);
    $pdf->Cell(35, 3, number_format(floatval($GT_total)), '1', 0, 'C');
    $pdf->Ln();
}

function getAmount($money)
{

    $cleanString = preg_replace('/([^0-9\.,])/i', '', $money);
    $onlyNumbersString = preg_replace('/([^0-9])/i', '', $money);

    $separatorsCountToBeErased = strlen($cleanString) - strlen($onlyNumbersString) - 1;

    $stringWithCommaOrDot = preg_replace('/([,\.])/', '', $cleanString, $separatorsCountToBeErased);
    $removedThousendSeparator = preg_replace('/(\.|,)(?=[0-9]{3,}$)/', '',  $stringWithCommaOrDot);

    return (float) str_replace(',', '.', $removedThousendSeparator);
}

function selisihnormal($jam_masuk, $jam_keluar)
{
    global $datenow;

    list($h, $m, $s) = explode(":", $jam_masuk);
    $s1 = (empty($s)) ? "00" : $s;
    $m1 = (empty($m)) ? "00" : $m;
    $h1 = (empty($h)) ? "00" : $h;

    $dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));

    list($H, $m, $s) = explode(":", $jam_keluar);
    $s2 = (empty($s)) ? "00" : $s;
    $m2 = (empty($m)) ? "00" : $m;
    $h2 = (empty($h)) ? "00" : $H;
    $dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));

    //pulang pagi	
    if ($dtAkhir < $dtAwal) {
        $totaljam = date("H:s", (mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
        $dtSelisih = $totaljam * 3600;
    } else {
        $dtSelisih = $dtAkhir - $dtAwal;
    }

    $totalmenit = abs($dtSelisih / 60);
    $jam = explode(".", $totalmenit / 60);
    $sisamenit = ($totalmenit / 60) - $jam[0];
    $sisamenit2 = abs($sisamenit * 60);

    if (strlen($sisamenit2) < 2) $sisamenit2 = "0" . $sisamenit2;

    $jml_jam = $jam[0];
    $jmljam = sprintf("%02d", $jml_jam);

    return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisih($jam_masuk, $jam_keluar)
{
    list($h, $m, $s) = explode(":", $jam_masuk);
    $s1 = (empty($s)) ? "00" : $s;
    $m1 = (empty($m)) ? "00" : $m;
    $h1 = (empty($h)) ? "00" : $h;
    $dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));

    list($h, $m, $s) = explode(":", $jam_keluar);
    $s2 = (empty($s)) ? "00" : $s;
    $m2 = (empty($m)) ? "00" : $m;
    $h2 = (empty($h)) ? "00" : $h;
    $dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
    $dtSelisih = $dtAkhir - $dtAwal;

    $totalmenit = abs($dtSelisih / 60);
    $jam = explode(".", $totalmenit / 60);
    $sisamenit = ($totalmenit / 60) - $jam[0];
    $sisamenit2 = abs($sisamenit * 60);

    if (strlen($sisamenit2) < 2) $sisamenit2 = "0" . $sisamenit2;

    $jml_jam = $jam[0];
    $jmljam = sprintf("%02d", $jml_jam);

    return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar)
{
    list($h, $m, $s) = explode(":", $jam_masuk);
    $s1 = (empty($s)) ? "00" : $s;
    $m1 = (empty($m)) ? "00" : $m;
    $h1 = (empty($h)) ? "00" : $h;
    $dtAwal = mktime($h1, $m1, $s1, substr($tglmasuk, 5, 2), substr($tglmasuk, 8, 2), substr($tglmasuk, 0, 4));

    list($h, $m, $s) = explode(":", $jam_keluar);
    $s2 = (empty($s)) ? "00" : $s;
    $m2 = (empty($m)) ? "00" : $m;
    $h2 = (empty($h)) ? "00" : $h;
    $dtAkhir = mktime($h2, $m2, $s2, substr($tglkeluar, 5, 2), substr($tglkeluar, 8, 2), substr($tglkeluar, 0, 4));
    $dtSelisih = $dtAkhir - $dtAwal;

    $totalmenit = abs($dtSelisih / 60);
    $jam = explode(".", $totalmenit / 60);
    $sisamenit = ($totalmenit / 60) - $jam[0];
    $sisamenit2 = abs($sisamenit * 60);

    if (strlen($sisamenit2) < 2) $sisamenit2 = "0" . $sisamenit2;

    $jml_jam = $jam[0];
    $jmljam = sprintf("%02d", $jml_jam);

    return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function setholiday($tgl)
{
    global $datenow;
    global $work_day;
    global $arrholiday;

    for ($inth = 1; $inth <= count($arrholiday); $inth++) {
        if ($arrholiday[$inth]["holidaydate"] == $tgl) {
            $work_day = 2;
        } //endif
    } //end for 
}//function holiday
