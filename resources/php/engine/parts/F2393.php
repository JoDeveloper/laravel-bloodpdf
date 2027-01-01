<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2393 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = __add64(((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t1), -5);
$t2 = __ltu64(7, $l2);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l3 = $t3;
do {
do {
do {
do {
do {
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 6; } elseif ($t4 === 2) { break 6; } elseif ($t4 === 3) { break 6; } elseif ($t4 === 4) { break 1; } elseif ($t4 === 5) { break 6; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 4; } else { break 3; }
} while (false);
do {
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t5 = __loadI328U($l0);
$t6 = ($t5 + 4294967196) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 6; } elseif ($t6 === 2) { break 5; } else { break 6; }
} while (false);
$l4 = 1;
$t7 = __loadI64((($l0 + 1) & 0xFFFFFFFF));
$t8 = ($t7 !== 7957695015191671401);
if ($t8) { break 5; }
break 6;
} while (false);
$t9 = F21::run((($l1 < -6917529027641081856)) ? $l0 : $l3, 1049983, 11);
$t10 = $t9;
if ($t10) { break 4; }
break 6;
} while (false);
$l4 = 1;
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t11 = __loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t12 = __loadI6432U($l0);
$t13 = ((($t11 << (32 & 63)) | $t12) !== 8245928668605214563);
if ($t13) { break 3; }
break 4;
} while (false);
do {
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t14 = __loadI328U($l0);
$l4 = $t14;
$t15 = ($l4 === 99);
if ($t15) { break 1; }
$t16 = ($l4 !== 119);
if ($t16) { break 3; }
$t17 = F21::run($l0, 1058947, 12);
$t18 = ($t17 === 0);
if ($t18) { break 5; }
break 3;
} while (false);
$t19 = F21::run($l0, 1058182, 12);
$t20 = ($t19 === 0);
if ($t20) { break 4; }
break 2;
} while (false);
$l4 = 1;
$t21 = __loadI64((($l0 + 1) & 0xFFFFFFFF));
$t22 = ($t21 === 7312272888394182255);
if ($t22) { break 2; }
} while (false);
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
return 1;
}
}
