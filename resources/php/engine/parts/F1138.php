<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3027) & 0xFFFFFFFF));
$t7 = $t6;
if ($t7) { break 1; }
do {
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = ($l6 !== $t8);
if ($t9) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t10;
break 2;
} while (false);
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F497::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l6);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 3032, $t11);
$t12 = F139::run($l0, ($l5 + 8) & 0xFFFFFFFF);
$l0 = $t12;
__storeI32($l4, $l0);
__storeI32($l3, $l6);
} while (false);
__storeI32($l1 + 84, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 3136) & 0xFFFFFFFF;
return;
} while (false);
F48::run(824746089, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
