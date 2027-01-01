<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F219 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \abs($l0);
$t0 = (((int)(($l2 < (0.7853981633974482)))) === 0);
if ($t0) { break 1; }
do {
$t1 = ($l0 != (0.0));
if ($t1) { break 1; }
$l3 = $l0;
break 3;
} while (false);
$t2 = F2752::run($l0, 0.0);
$l3 = $t2;
break 2;
} while (false);
do {
$t3 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t3) { break 1; }
F2759::run(($l1 + 24) & 0xFFFFFFFF, $l0);
do {
if (($addr = $l1 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = F2772::run($t6, $t7, $t8);
$l3 = $t9;
break 3;
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = F2773::run($l0, $t10);
$l3 = $t11;
break 2;
} while (false);
$l3 = NAN;
$t12 = __ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t12) { break 1; }
F2760::run($l1, $l2);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t16 = F2772::run($t13, $t14, $t15);
$l3 = $t16;
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}
