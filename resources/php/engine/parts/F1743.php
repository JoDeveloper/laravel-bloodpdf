<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1743 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l6 = $l4 + $l5;
$t4 = ($l3 > $l6);
if ($t4) { break 1; }
$t5 = ($l6 != $l6);
if ($t5) { break 1; }
do {
$t6 = ($l3 == $l6);
if ($t6) { break 1; }
$l3 = $l6;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
do {
$t7 = ($l2 > $l3);
if ($t7) { break 1; }
$t8 = ($l3 != $l3);
if ($t8) { break 1; }
do {
$t9 = ($l2 == $l3);
if ($t9) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
__storeF64($l0, $l2);
do {
if (($addr = $l0 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t10;
$t11 = ($l7 !== 1);
if ($t11) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, $l5 + $t12);
} while (false);
if (($addr = $l1 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t13;
__storeI328($l0 + 32, $l8 & $l7);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
__storeF64($l0 + 24, ($l8) ? ($l4 + $l3) : $l3);
}
}
