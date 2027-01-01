<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1547 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
if (($addr = $l1 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
__storeF64($l7 + 648, $l6);
__storeF64($l7 + 640, $l5);
__storeF64($l7 + 632, $l4);
__storeF64($l7 + 624, $l3);
if (($addr = $l1 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1865::run($l0, $t2, ($l7 + 624) & 0xFFFFFFFF);
break 2;
} while (false);
F1562::run($l0);
$t3 = F1590::run($l3);
$l8 = $t3;
$t4 = F1590::run($l4);
$l9 = $t4;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5 + $t6;
do {
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = $l3 + $l5;
$l3 = $t7 + $t8;
$t10 = (((int)(((\abs(($t9 - $l3))) < (0.01)))) === 0);
if ($t10) { break 1; }
$t11 = F1590::run($l3);
$l11 = $t11 - $l8;
break 2;
} while (false);
$t12 = F1590::run($l5);
$l11 = $t12;
} while (false);
do {
do {
$t13 = (((int)(((\abs((($l4 + $l6) - $l10))) < (0.01)))) === 0);
if ($t13) { break 1; }
$t14 = F1590::run($l10);
$l10 = $t14 - $l9;
break 2;
} while (false);
$t15 = F1590::run($l6);
$l10 = $t15;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
$l4 = __fdiv($l5, $l12);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
$l3 = __fdiv($l6, $l13);
$t18 = ($l4 < $l3);
if ($t18) { break 1; }
$t19 = ($l3 != $l3);
if ($t19) { break 1; }
do {
$t20 = ($l4 == $l3);
if ($t20) { break 1; }
$l4 = $l3;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeI64($l7 + 664, 0);
__storeI64($l7 + 672, 0);
$l3 = (($l11 > (0.0))) ? (__fdiv($l11, $l5)) : (1.0);
__storeF64($l7 + 656, $l3 * $l4);
$l11 = (($l10 > (0.0))) ? (__fdiv($l10, $l6)) : (1.0);
__storeF64($l7 + 680, $l11 * $l4);
__storeF64($l7 + 696, $l9 + ($l11 * (($l6 - ($l13 * $l4)) * (0.5))));
__storeF64($l7 + 688, $l8 + ($l3 * (($l5 - ($l12 * $l4)) * (0.5))));
F1565::run($l0, ($l7 + 656) & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l14 === 0);
if ($t23) { break 2; }
__copy($__bloodpdfEngineM, $l7, $l2, 624);
F1866::run($l7);
F60::run($l0, $l7);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l2 = ($l2 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1409::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 704) & 0xFFFFFFFF;
}
}
