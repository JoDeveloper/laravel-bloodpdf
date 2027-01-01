<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1515 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F508::run($l4, ($l0 + 1472) & 0xFFFFFFFF, $l3);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l6 = $t1;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = __loadF64((($l1 + 80) & 0xFFFFFFFF));
$l8 = $t3;
$l9 = (($l5 + $l6) + $l7) + $l8;
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = F1188::run($t6, \unpack('e', \pack('q', $t7))[1], $l5, $l6, $l7, $l8);
$l2 = $t8;
break 2;
} while (false);
$l2 = $l2 - $l9;
} while (false);
$t9 = F1113::run($l0, $l2, $l3, $l5, $l6, $l7, $l8);
$l3 = $t9;
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l9 + $l3;
}
}
