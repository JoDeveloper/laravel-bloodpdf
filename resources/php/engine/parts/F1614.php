<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1614 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, 0);
F666::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1221208);
do {
do {
if (($addr = $l2 + 248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t2);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 288, $t3);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t4);
F65::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
__storeI64($l2 + 216, $l3);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 208, $t6);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t7);
do {
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
F670::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
__storeI64($l2 + 144, $l4);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
__storeI64($l2 + 136, $l5);
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 132, $t12);
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
__storeI32($l2 + 128, $l6);
do {
$t14 = ($l3 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
$l7 = 1;
do {
$l8 = (int)(($l4 < -6917529027641081856));
$t15 = ((($l8) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 5);
if ($t15) { break 1; }
$t16 = F21::run(($l8) ? (($l2 + 128) & 0xFFFFFFFF) : $l6, 1057811, 5);
$l7 = (int)(($t16 !== 0));
} while (false);
do {
$t17 = ($l4 < 1);
if ($t17) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$l1 = 1;
break 2;
} while (false);
do {
do {
do {
$t19 = F1605::run($l0, $l1, 1221256);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
$t21 = F1612::run($l0, $l1);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 3; }
break 2;
} while (false);
$t23 = F1605::run($l0, $l1, 1243968);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
F666::run(($l2 + 96) & 0xFFFFFFFF, $l0, $l1, 1246128);
do {
do {
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = $t25;
if ($t26) { break 1; }
$l4 = 0;
$l3 = 4;
$l7 = 0;
$l6 = 1050532;
break 2;
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l2 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t29;
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
} while (false);
__storeI64($l2 + 184, $l3);
__storeI32($l2 + 180, $l7);
__storeI32($l2 + 176, $l6);
__storeI64($l2 + 192, $l4);
F65::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t31;
__storeI64($l2 + 168, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t32);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t33);
do {
$t34 = ($l4 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
F670::run($l2, ($l2 + 152) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
__storeI64($l2 + 240, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t36;
__storeI64($l2 + 232, $l5);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 224, $t37);
do {
$t38 = ($l3 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t39) { break 1; }
$t40 = ($l4 < 1);
if ($t40) { break 2; }
F64::run(($l2 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
$t41 = F383::run(1221400, ($l2 + 224) & 0xFFFFFFFF);
$l7 = $t41;
do {
$t42 = ($l4 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 224) & 0xFFFFFFFF);
} while (false);
$t43 = (($l7 & 1) === 0);
if ($t43) { break 2; }
} while (false);
$t44 = F1612::run($l0, $l1);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 2; }
} while (false);
$l1 = 0;
break 2;
} while (false);
$t46 = F672::run($l0, $l1, 1221232);
$l1 = $t46 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l1;
}
}
