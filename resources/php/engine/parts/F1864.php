<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1864 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
$t1 = ($l11 <= (0.001));
if ($t1) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
$t3 = ($l12 <= (0.001));
if ($t3) { break 1; }
$l8 = $l8 + (($l2 * $l6) + ($l3 * $l7));
do {
$l6 = __fdiv((($l4 - $l2) * $l6), $l11);
$l7 = __fdiv((($l5 - $l3) * $l7), $l12);
$l3 = ($l6 * $l6) + ($l7 * $l7);
$t4 = (((int)(($l3 < (1.0E-12)))) === 0);
if ($t4) { break 1; }
$t5 = F372::run($l8, 0.0, 1.0);
$l7 = $t5;
do {
do {
$t6 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l13 = $t6;
$t7 = (((int)(($l13 === 0))) === 0);
if ($t7) { break 1; }
$l9 = 0;
break 2;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
$l14 = ($l9 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l14 + 4294967291) & 0xFFFFFFFF));
if (($addr = $l9 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l6 = (float)$t10;
$l6 = (($l7 * (((float)$t9) - $l6)) + $l6) + (0.5);
$t11 = __loadI328U((($l14 + 4294967290) & 0xFFFFFFFF));
if (($addr = $l9 + 34) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = (((($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))))) << (24 & 31)) & 0xFFFFFFFF;
$l6 = (float)$t12;
$l6 = (($l7 * (((float)$t11) - $l6)) + $l6) + (0.5);
$t14 = __loadI328U((($l14 + 4294967289) & 0xFFFFFFFF));
if (($addr = $l9 + 33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t13 | ((((($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))))) << (16 & 31)) & 0xFFFFFFFF);
$l6 = (float)$t15;
$l6 = (($l7 * (((float)$t14) - $l6)) + $l6) + (0.5);
$t17 = __loadI328U((($l14 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l9 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t16 | ((((($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))))) << (8 & 31)) & 0xFFFFFFFF);
$l6 = (float)$t18;
$l7 = (($l7 * (((float)$t17) - $l6)) + $l6) + (0.5);
$l9 = $t19 | ((($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0))))));
} while (false);
F1853::run($l0, $l1, $l9);
break 2;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 72, $t20);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 80, $t21);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 88, $t22);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
F1554::run(($l10 + 72) & 0xFFFFFFFF);
__storeF64($l10 + 96, $l4);
__storeI3216($l10 + 137, 1);
$l4 = __fdiv($l8, $l3);
__storeF64($l10 + 112, $l5 - ($l7 * $l4));
__storeF64($l10 + 104, $l2 - ($l6 * $l4));
if (($addr = $l9 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l10 + 136, $t26);
$l3 = __fdiv(((1.0) - $l8), $l3);
__storeF64($l10 + 128, $l5 + ($l7 * $l3));
__storeF64($l10 + 120, $l2 + ($l6 * $l3));
__fill($__bloodpdfEngineM, ($l10 + 8) & 0xFFFFFFFF, 0, 64);
__storeI64($l10 + 48, -4647714812233515008);
__storeI64($l10 + 40, -4647714812233515008);
F1555::run($l0, $l1, ($l10 + 8) & 0xFFFFFFFF, ($l10 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
}
}
