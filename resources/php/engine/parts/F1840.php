<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1840 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l4 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } else { break 1; }
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t1);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t4);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l3, 64);
break 4;
} while (false);
$l2 = ($l2 + 64) & 0xFFFFFFFF;
F1552::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l2);
F1402::run($l5, $l3, $l2);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t5);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t6);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t7);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t8);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 3;
} while (false);
$l4 = ($l2 + 64) & 0xFFFFFFFF;
F1552::run(($l5 + 160) & 0xFFFFFFFF, $l1, $l4);
F1402::run(($l5 + 96) & 0xFFFFFFFF, $l3, $l4);
$l1 = ($l2 + 32) & 0xFFFFFFFF;
F1552::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, $l1);
F1402::run($l5, ($l5 + 96) & 0xFFFFFFFF, $l1);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t9);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t12);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
$l9 = 0.0;
$l10 = 0.0;
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
$l13 = ($l11 + $t17) + $l12;
$t19 = (((int)(($l13 >= (0.0)))) === 0);
if ($t19) { break 1; }
$l10 = $l13;
$t20 = ($l13 != (0.0));
if ($t20) { break 1; }
$l10 = 0.0;
} while (false);
$l7 = $l7 - $l6;
$l8 = $l8 - $l11;
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t22;
$l14 = ($l6 + $t21) + $l13;
$t23 = (((int)(($l14 >= (0.0)))) === 0);
if ($t23) { break 1; }
$l9 = $l14;
$t24 = ($l14 != (0.0));
if ($t24) { break 1; }
$l9 = 0.0;
} while (false);
F1767::run($l5, $l3, ($l11 + (($l6 + $l12) + $l13)) * (0.25));
__storeF64($l0 + 24, $l9);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l8);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
