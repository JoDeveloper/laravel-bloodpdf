<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F939 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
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
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = __loadF64($l1);
$l3 = $t3;
$t4 = (((int)(($l3 <= (0.0)))) === 0);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
return;
} while (false);
$l4 = 7;
do {
do {
do {
$t5 = ($l2 + 4294967288) & 0xFFFFFFFF;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 1; } else { break 2; }
} while (false);
$l4 = 6;
break 2;
} while (false);
$l4 = $l2;
} while (false);
__storeI3216($l0 + 13, 0);
__storeI328($l0 + 12, $l4);
$t6 = F963::run($l3);
__storeF64($l0, $t6);
$t7 = __loadI32($l1 + 8);
__storeI32($l0 + 8, $t7);
}
}
