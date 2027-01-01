<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F815 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t3 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t4;
$t5 = F814::run($l2, $l7);
$l2 = $t5;
if (($addr = $l6 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t6;
$t7 = F814::run($l3, $l6);
$l3 = $t7 & 255;
do {
do {
$l2 = $l2 & 255;
$t8 = ($l2 !== $l7);
if ($t8) { break 1; }
$t9 = ($l3 === ($l6 & 255));
if ($t9) { break 2; }
} while (false);
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F497::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l5);
__storeI328($l4 + 3091, $l3);
__storeI328($l4 + 3090, $l2);
$t10 = F139::run($l0, ($l4 + 8) & 0xFFFFFFFF);
__storeI32($l1 + 84, $t10);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
return;
} while (false);
F48::run(537781272, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
