<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1345 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l10 = 0;
$l11 = 4000000000;
$l12 = (($l5 & 255) + 4294967295) & 0xFFFFFFFF;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
do {
do {
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = F1258::run($l2, $l3, $l4, ($l0 + 1112) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
do {
do {
do {
$t4 = $l12;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 4; }
} while (false);
$t5 = __loadI328U((($l0 + 1613) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 3; }
break 4;
} while (false);
$t7 = __loadI328U((($l0 + 1614) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = __loadI328U((($l0 + 1613) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10) { break 2; }
$t11 = __loadI328U((($l0 + 1614) & 0xFFFFFFFF));
$t12 = $t11;
if ($t12) { break 2; }
} while (false);
do {
$t13 = ($l8 === 0);
if ($t13) { break 1; }
$t14 = F79::run($l0, $l8);
$t15 = (($t14 & 65535) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = __loadI3216U((($l0 + 1604) & 0xFFFFFFFF));
$t17 = __loadI3216U((($l0 + 1606) & 0xFFFFFFFF));
$t18 = __loadI328U((($l0 + 1612) & 0xFFFFFFFF));
$t19 = __loadF64((($l0 + 1592) & 0xFFFFFFFF));
$t20 = F1261::run($l6, $l7, $l9, $t16, $t17, $t18, $t19);
$l5 = $t20;
$t21 = ($l5 >= $l11);
if ($t21) { break 1; }
$t22 = __loadI32((($l0 + 1600) & 0xFFFFFFFF));
$l10 = $t22;
$l13 = 1;
$l11 = $l5;
$t23 = ($l5 === 0);
if ($t23) { break 3; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 1624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return ($l10 << (32 & 63)) | ($l13 & 255);
}
}
