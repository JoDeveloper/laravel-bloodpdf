<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1496 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F78::run(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 3328499021);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
F78::run(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 3328499021);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
if (($addr = $l7 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t4;
$t5 = F267::run($l2, 1, 3328499021);
$l13 = ($t5 & 0xFFFFFFFF);
$t6 = F267::run($l2, 8, 3328499021);
$l18 = ($t6 & 0xFFFFFFFF);
$t7 = F267::run($l2, 1, 3328499021);
$l12 = ($t7 & 0xFFFFFFFF);
$t8 = F267::run($l2, 8, 3328499021);
$l19 = ($t8 & 0xFFFFFFFF);
$t9 = F267::run($l2, 8, 3328499021);
$l11 = ($t9 & 0xFFFFFFFF);
$t10 = F267::run($l2, 8, 3328499021);
$l20 = ($t10 & 0xFFFFFFFF);
$t11 = F267::run($l2, 1, 3328499021);
$l10 = ($t11 & 0xFFFFFFFF);
$t12 = F267::run($l2, 1, 3328499021);
$l21 = ($t12 & 0xFFFFFFFF);
} while (false);
$l22 = $l5 & 255;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t13 = ($l2 === $l9);
if ($t13) { break 1; }
F1506::run(($l7 + 88) & 0xFFFFFFFF, $l1);
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t14;
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t15;
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t16;
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t17;
if (($addr = $l7 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t18;
if (($addr = $l7 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t19;
if (($addr = $l7 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t20;
__storeI328((($l15 + $l23) & 0xFFFFFFFF), $l30);
__storeI328((($l16 + $l23) & 0xFFFFFFFF), $l29);
__storeI328((($l13 + $l23) & 0xFFFFFFFF), $l28);
do {
$t21 = ($l4 !== $l9);
if ($t21) { break 1; }
F48::run(1664249510, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = __loadI328U((($l3 + $l23) & 0xFFFFFFFF));
$t23 = ($t22 === 1);
if ($t23) { break 7; }
F1508::run(($l7 + 24) & 0xFFFFFFFF, $l30, $l27, $l26, $l5, $l6);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = (($t25 === 0)) ? (0.0) : $t24;
__storeF64((($l11 + $l8) & 0xFFFFFFFF), $l26);
F1508::run(($l7 + 8) & 0xFFFFFFFF, $l29, $l25, $l24, $l5, $l6);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t26;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t27;
do {
$t28 = (($l28 & 1) === 0);
if ($t28) { break 1; }
do {
$t29 = (((int)(($l32 === 0))) === 0);
if ($t29) { break 1; }
$l24 = ($l22) ? $l25 : (1000000000.0);
break 6;
} while (false);
$l24 = \unpack('e', \pack('q', $l31))[1];
break 5;
} while (false);
$t30 = ($l32 === 1);
if ($t30) { break 3; }
$l28 = $l10;
$t31 = (($l29 & 255) !== 4);
if ($t31) { break 6; }
__storeI328((($l12 + $l23) & 0xFFFFFFFF), 1);
$l24 = 0.0;
$t32 = (((int)(($l25 >= (0.0)))) === 0);
if ($t32) { break 2; }
$t33 = ($l25 == (0.0));
if ($t33) { break 2; }
$l29 = $l19;
$l24 = $l25;
$l28 = $l10;
break 5;
} while (false);
__storeI64($l0 + 232, $l2);
__storeI64($l0 + 224, $l2);
__storeI32($l0 + 220, 0);
__storeI32($l0 + 216, $l21);
__storeI64($l0 + 208, $l2);
__storeI64($l0 + 200, $l2);
__storeI32($l0 + 196, 0);
__storeI32($l0 + 192, $l10);
__storeI64($l0 + 184, $l2);
__storeI64($l0 + 176, $l2);
__storeI32($l0 + 172, 0);
__storeI32($l0 + 168, $l20);
__storeI64($l0 + 160, $l2);
__storeI64($l0 + 152, $l2);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l11);
__storeI64($l0 + 136, $l2);
__storeI64($l0 + 128, $l2);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l19);
__storeI64($l0 + 112, $l2);
__storeI64($l0 + 104, $l2);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l12);
__storeI64($l0 + 88, $l2);
__storeI64($l0 + 80, $l2);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l18);
__storeI64($l0 + 64, $l2);
__storeI64($l0 + 56, $l2);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l13);
__storeI64($l0 + 40, $l17);
__storeI64($l0 + 32, $l2);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l16);
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l15);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
return;
} while (false);
$l29 = $l19;
$l28 = $l10;
break 3;
} while (false);
do {
$l24 = \unpack('e', \pack('q', $l31))[1];
$t34 = ($l26 > $l24);
if ($t34) { break 1; }
$t35 = ($l24 != $l24);
if ($t35) { break 1; }
do {
$t36 = ($l26 != $l24);
if ($t36) { break 1; }
$l24 = \unpack('e', \pack('q', ($l31 & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$l29 = $l20;
$l28 = $l21;
break 3;
} while (false);
$l29 = $l20;
$l24 = $l26;
$l28 = $l21;
break 2;
} while (false);
$l29 = $l18;
$l28 = $l10;
} while (false);
__storeF64((($l29 + $l8) & 0xFFFFFFFF), $l24);
} while (false);
__storeI328((($l28 + $l23) & 0xFFFFFFFF), 1);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l1 = ($l1 + 64) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
