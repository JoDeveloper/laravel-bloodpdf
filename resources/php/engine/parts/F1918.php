<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1918 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1895::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2, 1232176);
do {
do {
do {
do {
do {
do {
if (($addr = $l3 + 240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
__storeI64($l3 + 232, $l4);
if (($addr = $l3 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 224, $t3);
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 216, $t4);
__storeI64($l3 + 79, $l4);
if (($addr = $l3 + 225) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t5);
if (($addr = $l3 + 217) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t6);
if (($addr = $l3 + 209) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t7);
break 2;
} while (false);
F1895::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1232320);
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t8;
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 79, $t9);
if (($addr = $l3 + 225) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t10);
if (($addr = $l3 + 217) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t11);
if (($addr = $l3 + 209) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t12);
$t13 = ($l2 === 0);
if ($t13) { break 2; }
} while (false);
if (($addr = $l3 + 79) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t14);
if (($addr = $l3 + 71) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t15);
if (($addr = $l3 + 63) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t16);
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
if (($addr = $l3 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t19;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t20;
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 >= 1);
if ($t22) { break 2; }
break 3;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 176, $l4);
__storeI64($l3 + 168, $l5);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
do {
do {
do {
do {
$t23 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1240384);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$l6 = (($l4 >> 56) & 255);
$l1 = (int)(($l4 < -6917529027641081856));
$t25 = !__ltu64(1, (($l1) ? ($l6 & 30) : $l5));
if ($t25) { break 2; }
__storeI32($l3 + 116, 0);
__storeI64($l3 + 128, (($l4 === 0)) ? 0 : -5764607523034234880);
$l4 = ($l1) ? ($l6 & 31) : $l5;
__storeI64($l3 + 120, $l4);
__storeI32($l3 + 112, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
F521::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 1, $l4, 0, 97456899);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
__storeI64($l3 + 136, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
__storeI64($l3 + 152, $l4);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t28;
__storeI64($l3 + 144, $l6);
__storeI64($l3 + 104, $l4);
__storeI64($l3 + 88, $l5);
__storeI64($l3 + 96, $l6);
do {
do {
$t29 = ($l4 > 0);
if ($t29) { break 1; }
$t30 = ($l4 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run(($l3 + 88) & 0xFFFFFFFF);
} while (false);
do {
$t31 = ($l4 < 1);
if ($t31) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t34);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t35);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t36);
break 5;
} while (false);
$t37 = ($l4 < 1);
if ($t37) { break 3; }
break 2;
} while (false);
$t38 = ($l4 < 1);
if ($t38) { break 2; }
} while (false);
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
