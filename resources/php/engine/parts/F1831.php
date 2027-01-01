<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1831 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = 0.0;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 >= (0.0));
if ($t1) { break 1; }
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = (((int)(($l5 >= (0.0)))) === 0);
if ($t3) { break 1; }
$l3 = $l5;
$t4 = ($l5 != (0.0));
if ($t4) { break 1; }
$l3 = 0.0;
} while (false);
$l6 = 0.0;
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$t6 = (((int)(($l5 >= (0.0)))) === 0);
if ($t6) { break 1; }
$l6 = $l5;
$t7 = ($l5 != (0.0));
if ($t7) { break 1; }
$l6 = 0.0;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$l7 = $l8;
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
$t12 = ($l8 > $l3);
if ($t12) { break 1; }
$l7 = $l8;
$t13 = ($l3 != $l3);
if ($t13) { break 1; }
$l7 = $l3;
$t14 = ($l8 != $l3);
if ($t14) { break 1; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
$l5 = $l9;
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
$t17 = ($l9 > $l6);
if ($t17) { break 1; }
$l5 = $l9;
$t18 = ($l6 != $l6);
if ($t18) { break 1; }
$l5 = $l6;
$t19 = ($l9 != $l6);
if ($t19) { break 1; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
do {
$l8 = $l8 + $l4;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l3 + $t20;
$t21 = ($l8 < $l3);
if ($t21) { break 1; }
$t22 = ($l3 != $l3);
if ($t22) { break 1; }
do {
$t23 = ($l8 == $l3);
if ($t23) { break 1; }
$l8 = $l3;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $l9 + $t24;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l6 + $t25;
$t26 = ($l9 < $l3);
if ($t26) { break 1; }
$t27 = ($l3 != $l3);
if ($t27) { break 1; }
do {
$t28 = ($l9 == $l3);
if ($t28) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
$l6 = 0.0;
$l3 = 0.0;
do {
$l8 = $l8 - $l7;
$t29 = (((int)(($l8 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l3 = $l8;
$t30 = ($l8 != (0.0));
if ($t30) { break 1; }
$l3 = 0.0;
} while (false);
$l8 = $l9 - $l5;
$t31 = (((int)(($l8 >= (0.0)))) === 0);
if ($t31) { break 1; }
$l6 = 0.0;
$t32 = ($l8 == (0.0));
if ($t32) { break 1; }
$l6 = $l8;
} while (false);
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l3);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l7);
}
}
