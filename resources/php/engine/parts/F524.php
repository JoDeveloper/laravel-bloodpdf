<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F524 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
do {
$t0 = __loadI328U($l1 + 12);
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
$t3 = __loadF64($l1);
$l3 = $t3;
$t4 = ($l3 <= (0.0));
if ($t4) { break 1; }
__storeI3216($l0 + 13, 0);
__storeI328($l0 + 12, $l2);
$t5 = F1517::run($l3);
__storeF64($l0, $t5);
$t6 = __loadI32($l1 + 8);
__storeI32($l0 + 8, $t6);
return;
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
}
}
