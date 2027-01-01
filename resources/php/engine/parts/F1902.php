<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1902 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 40) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l1 + 56);
$l2 = $t0;
__storeI64($l1 + 80, $l2);
$t1 = __loadI64($l1 + 48);
__storeI64($l1 + 72, $t1);
$t2 = __loadI64($l1 + 40);
__storeI64($l1 + 64, $t2);
F831::run(($l1 + 16) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
$t3 = __loadI64($l1 + 32);
$l3 = $t3;
$t4 = __loadI64($l1 + 24);
$l4 = $t4;
$t5 = __loadI32($l1 + 20);
$l5 = $t5;
$t6 = __loadI32($l1 + 16);
$l0 = $t6;
do {
$t7 = ($l2 < 1);
if ($t7) { break 1; }
F64::run(($l1 + 64) & 0xFFFFFFFF);
} while (false);
__storeI32($l1 + 92, $l5);
__storeI64($l1 + 104, $l3);
__storeI64($l1 + 96, $l4);
__storeI32($l1 + 88, $l0);
do {
do {
$l5 = (int)(($l3 < -6917529027641081856));
$l4 = __add64((($l5) ? ((__shru64($l3, 56)) & 31) : $l4), -4);
$t8 = __ltu64(2, $l4);
if ($t8) { break 1; }
$l0 = ($l5) ? (($l1 + 88) & 0xFFFFFFFF) : $l0;
do {
do {
$t9 = ($l4 & 0xFFFFFFFF);
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 1; } else { break 2; }
} while (false);
$t10 = F21::run($l0, 1055763, 6);
$t11 = $t10;
if ($t11) { break 2; }
$l4 = 26214401;
$t12 = ($l3 < 1);
if ($t12) { break 3; }
F64::run(($l1 + 88) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = __loadI32($l0);
$t14 = ($t13 !== 1684828002);
if ($t14) { break 1; }
$l4 = 45875201;
$t15 = ($l3 < 1);
if ($t15) { break 2; }
F64::run(($l1 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
F834::run($l1, ($l1 + 88) & 0xFFFFFFFF);
$t16 = __loadI64($l1 + 8);
$l6 = $t16;
$t17 = __loadI64($l1);
$l2 = $t17;
do {
$t18 = ($l3 < 1);
if ($t18) { break 1; }
F64::run(($l1 + 88) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
$t19 = ($l2 !== 1);
if ($t19) { break 1; }
$l7 = \unpack('e', \pack('q', $l6))[1];
$t20 = (((int)(($l7 >= (1.0)))) === 0);
if ($t20) { break 1; }
$t21 = (((int)(($l7 <= (1000.0)))) === 0);
if ($t21) { break 1; }
do {
$t22 = (((int)(($l7 < (100.0)))) === 0);
if ($t22) { break 1; }
$l4 = 6553601;
break 2;
} while (false);
do {
$t23 = (((int)(($l7 > (900.0)))) === 0);
if ($t23) { break 1; }
$l4 = 58982401;
break 2;
} while (false);
$l7 = $l7 + (0.5);
$l4 = ((((($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (65535.0))))))) << (16 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return $l4;
}
}
