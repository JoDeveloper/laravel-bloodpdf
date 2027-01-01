<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1757 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \abs($l0);
$t0 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t0) { break 1; }
do {
$t1 = (((int)(($l2 < (0.7853981633974482)))) === 0);
if ($t1) { break 1; }
do {
$t2 = (((int)(($l2 < (7.450580596923828E-9)))) === 0);
if ($t2) { break 1; }
$l3 = $l0;
break 4;
} while (false);
$t3 = F2776::run($l0, 0.0, 0);
$l3 = $t3;
break 3;
} while (false);
$l3 = $l0 * (0.6366197723675814);
$l3 = __ftrunc(($l3 + ((($l3 < (0.0))) ? (-0.5) : (0.5))));
F2749::run(($l1 + 8) & 0xFFFFFFFF, $l0, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = F2776::run($t4, $t5, ((\unpack('q', \pack('e', ($l3 + (6755399441055744.0))))[1]) & 0xFFFFFFFF));
$l3 = $t6;
break 2;
} while (false);
$l3 = NAN;
$t7 = __ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t7) { break 1; }
F2760::run(($l1 + 24) & 0xFFFFFFFF, $l2);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = F2776::run($t8, $t9, $t10);
$l3 = $t11;
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}
