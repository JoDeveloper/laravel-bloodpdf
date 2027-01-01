<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1135 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = F635::run($l0, $l1, $t1);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$l8 = $t2 + $l7;
$t4 = ($l6 > $l8);
if ($t4) { break 1; }
$t5 = ($l8 != $l8);
if ($t5) { break 1; }
do {
$t6 = ($l6 == $l8);
if ($t6) { break 1; }
$l6 = $l8;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
__storeF64($l4, $l6);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
$l4 = (int)(($l8 > (0.0)));
__storeI328($l5, $t7 | $l4);
do {
do {
$t9 = $l4;
if ($t9) { break 1; }
$t10 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
__storeF64($l3, $l2 + ($l7 + $l8));
} while (false);
}
}
