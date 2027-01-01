<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1064 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 128, $l4);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t1);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t2);
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l3 + 168, $l5);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l3 + 160, $l6);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t5);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 112) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 24) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t7 = F63::run(1221632, ($l3 + 152) & 0xFFFFFFFF);
$t8 = $t7;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } else { break 4; }
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI328($l7 + 16, 0);
$l1 = 1;
break 5;
} while (false);
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI328($l7 + 16, 0);
$l1 = 2;
break 4;
} while (false);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t13 = ($l4 !== 0);
if ($t13) { break 1; }
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
F704::run(($l3 + 88) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
if (($addr = $l3 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
do {
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
$t17 = ($l4 !== 0);
if ($t17) { break 1; }
F344::run($l1, 0, $l5);
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t21;
F1079::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l8, $l9, $l10, $l11);
do {
do {
if (($addr = $l3 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 === 1);
if ($t23) { break 1; }
$l12 = 0.0;
$l2 = 0;
$l13 = 0.0;
break 2;
} while (false);
if (($addr = $l3 + 81) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 144, $t24);
if (($addr = $l3 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 147, $t25);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t27;
if (($addr = $l3 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t28;
} while (false);
do {
do {
do {
$t29 = ($l4 === 1);
if ($t29) { break 1; }
F1079::run(($l3 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l8, $l9, $l10, $l11);
F344::run($l1, $l4, $l5);
if (($addr = $l3 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 === 0);
if ($t31) { break 2; }
if (($addr = $l3 + 81) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 136, $t32);
if (($addr = $l3 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 139, $t33);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t34;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
if (($addr = $l3 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t36;
break 3;
} while (false);
F344::run($l1, 1, $l5);
} while (false);
$l9 = 0.0;
$l1 = 0;
$l8 = 0.0;
} while (false);
do {
$t37 = ($l2 | $l1) & 255;
if ($t37) { break 1; }
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
__storeF64($l0, $l12);
__storeF64($l0 + 24, $l9);
__storeI328($l0 + 16, $l2);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 17, $t38);
if (($addr = $l3 + 147) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 20, $t39);
__storeI328($l0 + 40, $l1);
if (($addr = $l3 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 41, $t40);
if (($addr = $l3 + 139) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 44, $t41);
__storeF64($l0 + 8, $l13);
__storeF64($l0 + 32, $l8);
$l1 = 3;
break 2;
} while (false);
__storeI328($l7 + 16, $l1);
} while (false);
__storeI328($l0 + 48, $l1);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
