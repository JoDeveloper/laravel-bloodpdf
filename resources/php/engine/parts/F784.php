<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F784 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $l2 & $t1;
$l4 = $l3 & 1;
$l5 = ($l4) ? $t0 : (0.0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$l7 = ($l4) ? $l6 : (0.0);
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$l4 = ($l4) ? $l8 : 0;
do {
do {
$t4 = (($l2 & 255) < 2);
if ($t4) { break 1; }
if (($addr = $l1 + 41) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
do {
do {
if (($addr = $l1 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = $l3 & ((int)(($l4 <= $l8)));
if ($t8) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
break 2;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
$l7 = (($l4 === $l8)) ? ((($l7 > $l6)) ? $l7 : $l6) : $l6;
$l4 = $l8;
} while (false);
$l2 = 1;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
$l5 = ($l3 & 1) ? ((($l6 > $l5)) ? $l6 : $l5) : $l6;
break 2;
} while (false);
$l2 = $l3;
} while (false);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l7);
__storeI32($l0 + 4, $l4);
__storeI328($l0, $l2 & 1);
}
}
