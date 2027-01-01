<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1601 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = F252::run($l4, $l6);
$l7 = $t1;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = F252::run(($l4 + 24) & 0xFFFFFFFF, $l9);
$l10 = $t4;
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 4607182418800017408);
__storeI64($l5 + 160, 0);
$l11 = $l7 + $l8;
__storeF64($l5 + 176, $l11);
__storeI64($l5 + 168, 4607182418800017408);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l10 + $t5;
__storeF64($l5 + 184, $l12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
$l13 = 1.0;
$l14 = 0.0;
$l8 = 0.0;
$l10 = 0.0;
$l7 = 1.0;
$l15 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 5; } elseif ($t8 === 5) { break 6; } elseif ($t8 === 6) { break 7; } elseif ($t8 === 7) { break 15; } elseif ($t8 === 8) { break 8; } elseif ($t8 === 9) { break 9; } else { break 1; }
} while (false);
$t9 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$t10 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l15 = $t9 + ($l9 * (__fdiv($t10, (100.0))));
$t11 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t12 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l14 = $t11 + ($l6 * (__fdiv($t12, (100.0))));
$l8 = 0.0;
$l10 = 0.0;
$l7 = 1.0;
break 14;
} while (false);
$t13 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l7 = $t13;
$t14 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l13 = $t14;
break 11;
} while (false);
$t15 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l8 = $t15 * (0.017453292519943295);
$t16 = F1411::run($l8);
$l7 = $t16;
$t17 = F1410::run($l8);
$l8 = $t17;
$l10 = -$l8;
$l15 = 0.0;
$l13 = $l7;
break 12;
} while (false);
$t18 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t19 = F1602::run($t18 * (0.017453292519943295));
$l10 = $t19;
$t20 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$t21 = F1602::run($t20 * (0.017453292519943295));
$l8 = $t21;
break 7;
} while (false);
$t22 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t23 = F1602::run($t22 * (0.017453292519943295));
$l10 = $t23;
$l8 = 0.0;
break 6;
} while (false);
$t24 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t25 = F1602::run($t24 * (0.017453292519943295));
$l8 = $t25;
break 4;
} while (false);
$t26 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l15 = $t26;
$t27 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l14 = $t27;
$t28 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l7 = $t28;
$t29 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l10 = $t29;
$t30 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l8 = $t30;
$t31 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l13 = $t31;
break 8;
} while (false);
$t32 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t33 = F1411::run($t32 * (0.017453292519943295));
$l7 = $t33;
break 5;
} while (false);
$t34 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t35 = F1411::run($t34 * (0.017453292519943295));
$l13 = $t35;
$l8 = 0.0;
} while (false);
$l10 = 0.0;
} while (false);
$l7 = 1.0;
break 3;
} while (false);
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, 4607182418800017408);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 72, 4607182418800017408);
__storeF64($l5 + 88, -$l12);
__storeF64($l5 + 80, -$l11);
F1429::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
return;
} while (false);
$l8 = 0.0;
$l10 = 0.0;
} while (false);
$l15 = 0.0;
} while (false);
__storeF64($l5 + 136, $l15);
__storeF64($l5 + 128, $l14);
__storeF64($l5 + 120, $l7);
__storeF64($l5 + 112, $l10);
__storeF64($l5 + 104, $l8);
__storeF64($l5 + 96, $l13);
F1429::run($l5, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l5, 48);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
}
}
