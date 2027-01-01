<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1559 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = (((int)(($l5 <= (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = (((int)(($l4 <= (0.0)))) === 0);
if ($t3) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t4);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t6);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t7);
return;
} while (false);
do {
$t8 = $l3 & 1;
if ($t8) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t9);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t12);
return;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
$l7 = $l6;
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
$t15 = ($l6 < $l8);
if ($t15) { break 1; }
$l7 = $l6;
$t16 = ($l8 != $l8);
if ($t16) { break 1; }
$l7 = $l8;
$t17 = ($l6 != $l8);
if ($t17) { break 1; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
$l10 = $l9;
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t19;
$t20 = ($l9 < $l11);
if ($t20) { break 1; }
$l10 = $l9;
$t21 = ($l11 != $l11);
if ($t21) { break 1; }
$l10 = $l11;
$t22 = ($l9 != $l11);
if ($t22) { break 1; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l6 + $t23;
$l5 = $l5 + $l8;
$t24 = ($l6 > $l5);
if ($t24) { break 1; }
$t25 = ($l5 != $l5);
if ($t25) { break 1; }
do {
$t26 = ($l6 == $l5);
if ($t26) { break 1; }
$l6 = $l5;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l9 + $t27;
$l4 = $l4 + $l11;
$t28 = ($l5 > $l4);
if ($t28) { break 1; }
$t29 = ($l4 != $l4);
if ($t29) { break 1; }
do {
$t30 = ($l5 == $l4);
if ($t30) { break 1; }
$l5 = $l4;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l0 + 8, $l10);
__storeF64($l0, $l7);
__storeF64($l0 + 24, $l5 - $l10);
__storeF64($l0 + 16, $l6 - $l7);
}
}
