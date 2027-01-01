<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1534 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l5 = 0;
$l6 = 0;
break 2;
} while (false);
F1506::run(($l4 + 40) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t2;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
if (($addr = $l4 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t5;
if (($addr = $l4 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1508::run(($l4 + 24) & 0xFFFFFFFF, $t6, $t7, $t8, $l2, $l3);
$l5 = 0;
$l6 = 0;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
F1508::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9, $l8, $l2, $l3);
$l5 = 0;
$l6 = 0;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $l7 | ((int)(((\unpack('e', \pack('q', $t14))[1]) > (\unpack('e', \pack('q', $l10))[1]))));
$l6 = ($l1 & 1) ? 0 : $l10;
$l5 = (($l1 ^ 4294967295)) & 1;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
