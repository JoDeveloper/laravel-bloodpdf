<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1937 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 140, 0);
__storeI32($l5 + 136, 1097352);
__storeI64($l5 + 148, 0);
$l6 = 0;
__storeI32($l5 + 156, 0);
__storeI64($l5 + 116, 0);
__storeI32($l5 + 112, 1097352);
__storeI64($l5 + 124, 0);
__storeI32($l5 + 132, 0);
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
$l8 = ((($l5 + 32) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
do {
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 9; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 9; } elseif ($t2 === 5) { break 1; } else { break 9; }
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$l11 = $t3;
$l6 = $l6 & 1;
$t4 = ($l6 === 0);
if ($t4) { break 6; }
break 7;
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l12 = $t6;
$l11 = (int)(($l12 < -6917529027641081856));
$l10 = ($l11) ? $l10 : $t5;
$t7 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = ($l11) ? (((($l12 >> 56) & 255)) & 31) : $t7;
$t8 = (($l6 & 1) === 0);
if ($t8) { break 4; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
break 7;
} while (false);
F666::run(($l5 + 32) & 0xFFFFFFFF, $l7, $l4, ($l2 + 8) & 0xFFFFFFFF);
if (($addr = $l5 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 2; }
break 6;
} while (false);
__storeI328($l0 + 1, $l9);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t12);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t13);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t14);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t15);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t16);
__storeI328($l0, $l6 & 1);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
__storeI64($l5 + 80, $l12);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
__storeI64($l5 + 72, $l13);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
__storeI64($l5 + 64, $l14);
$l10 = (int)(($l12 < -6917529027641081856));
$l12 = ($l10) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l10 = ($l10) ? (($l5 + 64) & 0xFFFFFFFF) : (($l14 & 0xFFFFFFFF));
do {
$t20 = $l6 & 1;
if ($t20) { break 1; }
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 5; }
F64::run(($l5 + 64) & 0xFFFFFFFF);
break 5;
} while (false);
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 4; }
F64::run(($l5 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
break 3;
} while (false);
$t25 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l12 = $t25;
$t26 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l15 = (int)(($l12 < -6917529027641081856));
$t27 = ((($l15) ? (((($l12 >> 56) & 255)) & 31) : $t26) !== 8);
if ($t27) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI64((($l15) ? $l10 : $t28));
$t30 = ($t29 !== 7310590615319703398);
if ($t30) { break 1; }
$l6 = 1;
$l9 = $l11;
break 2;
} while (false);
$t31 = F1932::run($l1, $l10);
F807::run(($l5 + 8) & 0xFFFFFFFF, $l11, $t31);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
__storeI64($l5 + 104, $l12);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
__storeI64($l5 + 96, $l13);
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 92, $t34);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t35;
__storeI32($l5 + 88, $l10);
$l11 = (int)(($l12 < -6917529027641081856));
$l12 = ($l11) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l10 = ($l11) ? (($l5 + 88) & 0xFFFFFFFF) : $l10;
do {
$t36 = ($l6 === 0);
if ($t36) { break 1; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 < 1);
if ($t38) { break 2; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
