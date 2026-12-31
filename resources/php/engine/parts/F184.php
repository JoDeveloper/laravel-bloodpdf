<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F184 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
$t0 = (($l0 & 4294967040) !== 1536);
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + 385360) & 0xFFFFFFFF));
$s0 = ($t1 & 8) >> (3 & 31);
return $s0;
} while (false);
do {
$t2 = ($l0 >= 768);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
do {
$t3 = ((($l0 + 4294965046) & 0xFFFFFFFF) > 53);
if ($t3) { break 1; }
$t4 = ($l0 === 2274);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l0 === 1809);
if ($t5) { break 2; }
} while (false);
$l1 = 1;
do {
$t6 = ((($l0 + 4294965456) & 0xFFFFFFFF) < 27);
if ($t6) { break 1; }
$t7 = ((($l0 + 4294965871) & 0xFFFFFFFF) < 45);
if ($t7) { break 1; }
do {
$l2 = ($l0 + 4294965825) & 0xFFFFFFFF;
$t8 = ($l2 > 8);
if ($t8) { break 1; }
$t9 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 365;
if ($t9) { break 2; }
} while (false);
$t10 = ((($l0 + 4294964992) & 0xFFFFFFFF) < 3);
if ($t10) { break 1; }
do {
do {
$t11 = ($l0 + 4294964934) & 0xFFFFFFFF;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 1; }
} while (false);
$t12 = ($l0 === 2381);
if ($t12) { break 2; }
} while (false);
$t13 = ((($l0 + 4294964927) & 0xFFFFFFFF) < 8);
if ($t13) { break 1; }
do {
$l2 = ($l0 + 4294964911) & 0xFFFFFFFF;
$t14 = ($l2 > 18);
if ($t14) { break 1; }
$t15 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 393343;
if ($t15) { break 2; }
} while (false);
$t16 = ($l0 === 3633);
if ($t16) { break 1; }
$t17 = ((($l0 + 4294963660) & 0xFFFFFFFF) < 7);
if ($t17) { break 1; }
$l1 = 1;
$t18 = (((int)(($l0 < 880))) | ((((int)(((($l0 + 4294963641) & 0xFFFFFFFF) < 8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l0 + 4294958896) & 0xFFFFFFFF) < 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l0 + 4294960464) & 0xFFFFFFFF) < 80))) << (2 & 31)) & 0xFFFFFFFF));
if ($t18) { break 1; }
$t19 = (($l0 & 4294967232) === 7616);
if ($t19) { break 1; }
$s0 = (int)((($l0 & 4294967280) === 65056));
return $s0;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
return 1;
}
}
