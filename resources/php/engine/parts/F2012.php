<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2012 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F912::run($l9, $l0, $l7, $l8);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l1 - $t0;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
do {
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
__storeI328($l2, 1);
$l1 = $l8;
$l10 = $l7;
break 2;
} while (false);
do {
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$t5 = ($l1 < $l8);
if ($t5) { break 1; }
$t6 = ($l8 != $l8);
if ($t6) { break 1; }
$l11 = $l8;
$t7 = ($l1 != $l8);
if ($t7) { break 2; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
break 2;
} while (false);
$l11 = $l1;
} while (false);
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
$t9 = ($l1 > $l8);
if ($t9) { break 1; }
$t10 = ($l8 != $l8);
if ($t10) { break 1; }
do {
$t11 = ($l1 == $l8);
if ($t11) { break 1; }
$l1 = $l8;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
$t13 = ($l8 < $l7);
if ($t13) { break 1; }
$t14 = ($l7 != $l7);
if ($t14) { break 1; }
$l10 = $l7;
$t15 = ($l8 != $l7);
if ($t15) { break 2; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
break 2;
} while (false);
$l10 = $l8;
} while (false);
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
$t17 = ($l12 > $l7);
if ($t17) { break 1; }
$t18 = ($l7 != $l7);
if ($t18) { break 1; }
do {
$t19 = ($l12 != $l7);
if ($t19) { break 1; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$l8 = $l11;
break 2;
} while (false);
$l8 = $l11;
$l7 = $l12;
} while (false);
__storeF64($l5, $l1);
__storeF64($l3, $l8);
__storeF64($l4, $l10);
__storeF64($l6, $l7);
$__bloodpdfEngineG0 = ($l9 + 16) & 0xFFFFFFFF;
}
}
