<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F7 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = __loadI32(0 + 1292744);
$t1 = ($l0 !== $t0);
if ($t1) { break 1; }
__storeI32(0 + 1292744, 0);
return;
} while (false);
if (($addr = $l0 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
do {
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
$t4 = ($l0 === 0);
if ($t4) { break 1; }
__storeI32($l0 + 4, $l2);
} while (false);
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
__storeI32($l2 + 8, $l0);
break 2;
} while (false);
$t6 = F5::run($l1);
$l2 = $t6;
__storeI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1292748, $l0);
$t7 = $l0;
if ($t7) { break 1; }
F4::run($l2);
return;
} while (false);
}
}
