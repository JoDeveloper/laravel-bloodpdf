<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1887 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$l3 = \abs($l1);
$t0 = (((int)(($l3 < (0.7853981633974482)))) === 0);
if ($t0) { break 1; }
do {
$t1 = ($l1 != (0.0));
if ($t1) { break 1; }
$l3 = 1.0;
break 3;
} while (false);
$t2 = F2752::run($l1, 0.0);
$l1 = $t2;
$t3 = F2751::run($l3, 0.0);
$l3 = $t3;
break 2;
} while (false);
do {
do {
do {
$t4 = (((int)(($l3 < (67108864.0)))) === 0);
if ($t4) { break 1; }
F2759::run(($l2 + 72) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 1);
if ($t6) { break 2; }
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2774::run($l2, $t7, $t8, $t9);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t11;
break 4;
} while (false);
$t12 = !__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l1))[1]) << (1 & 63)));
if ($t12) { break 2; }
$l1 = NAN;
$l3 = NAN;
break 3;
} while (false);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2775::run(($l2 + 16) & 0xFFFFFFFF, $l1, $t13);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
break 2;
} while (false);
F2760::run(($l2 + 48) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2774::run(($l2 + 32) & 0xFFFFFFFF, $t16, $t17, $t18);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
$l1 = (($l1 < (0.0))) ? (-$l3) : $l3;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t20;
} while (false);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
