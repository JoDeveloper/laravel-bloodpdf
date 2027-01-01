<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2198 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = ($l4 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
$t3 = ($l8 <= (0.0));
if ($t3) { break 1; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = ($l9 <= (0.0));
if ($t5) { break 1; }
F65::run(($l7 + 24) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
__storeI64($l7 + 64, $l10);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 56, $t7);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 48, $t8);
F1744::run($l7, ($l7 + 48) & 0xFFFFFFFF);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
do {
$t12 = ($l10 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 76, 0);
__storeI32($l7 + 72, $l6);
__storeI64($l7 + 88, $l11);
__storeI64($l7 + 80, $l12);
$l13 = (int)(($l11 < -6917529027641081856));
$t13 = ((($l13) ? (((($l11 >> 56) & 255)) & 31) : $l12) !== 4);
if ($t13) { break 2; }
$t14 = __loadI32((($l13) ? (($l7 + 72) & 0xFFFFFFFF) : $l6));
$t15 = ($t14 !== 1701736302);
if ($t15) { break 2; }
do {
$t16 = ($l11 < 1);
if ($t16) { break 1; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = __fdiv($l9, $l4);
$l14 = $t17 - ($l2 * $l4);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = __fdiv($l8, $l3);
$l3 = $t18 - ($l1 * $l15);
break 3;
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t20;
$l15 = 1.0;
$l4 = 1.0;
break 2;
} while (false);
$l14 = __fdiv($l9, $l4);
$l15 = __fdiv($l8, $l3);
do {
do {
do {
do {
$t21 = F341::run(($l7 + 72) & 0xFFFFFFFF, 1231768);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$t23 = ($l15 > $l14);
if ($t23) { break 4; }
$t24 = ($l14 != $l14);
if ($t24) { break 4; }
$t25 = ($l15 != $l14);
if ($t25) { break 2; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
break 4;
} while (false);
$t26 = ($l15 < $l14);
if ($t26) { break 3; }
$t27 = ($l14 != $l14);
if ($t27) { break 3; }
$t28 = ($l15 == $l14);
if ($t28) { break 2; }
} while (false);
$l15 = $l14;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$l16 = 0.0;
do {
$t29 = F341::run(($l7 + 72) & 0xFFFFFFFF, 1232152);
$t30 = $t29 & 1;
if ($t30) { break 1; }
$t31 = F341::run(($l7 + 72) & 0xFFFFFFFF, 1231912);
$l16 = ($t31 & 1) ? (1.0) : (0.5);
} while (false);
do {
do {
$t32 = F341::run(($l7 + 72) & 0xFFFFFFFF, 1231984);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
$l14 = 0.0;
$t34 = ($l11 < 1);
if ($t34) { break 2; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = F341::run(($l7 + 72) & 0xFFFFFFFF, 1231720);
$l6 = $t35;
do {
$t36 = ($l11 < 1);
if ($t36) { break 1; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
} while (false);
$l14 = ($l6 & 1) ? (1.0) : (0.5);
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ((($l9 - ($l4 * $l15)) * $l14) + $t37) - ($l2 * $l15);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ((($l8 - ($l3 * $l15)) * $l16) + $t38) - ($l1 * $l15);
$l4 = $l15;
} while (false);
__storeI64($l0 + 8, 0);
__storeF64($l0, $l15);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 40, $l14);
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 24, $l4);
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
}
}
