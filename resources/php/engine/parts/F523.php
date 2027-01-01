<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F523 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
do {
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
$t1 = ($l2 !== 1);
if ($t1) { break 1; }
__storeI328($l0 + 12, 1);
__storeI64($l0, 0);
__storeI3216($l0 + 13, 0);
__storeI32($l0 + 8, 0);
return;
} while (false);
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
$t4 = ($l3 <= (0.0));
if ($t4) { break 1; }
__storeI3216($l0 + 13, 0);
__storeI328($l0 + 12, $l2);
$t5 = F1557::run($l3);
__storeF64($l0, $t5);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 8, $t6);
return;
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
}
}
