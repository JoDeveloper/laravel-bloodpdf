<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1842 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
do {
do {
do {
do {
do {
$t0 = __loadI328U($l1 + 20);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l2 = $t2;
$t3 = $l2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 3; }
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
$l1 = 4294967295;
break 4;
} while (false);
$t4 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t4);
$t5 = __loadI64($l1);
__storeI64($l0, $t5);
break 2;
} while (false);
do {
$t6 = __loadF64($l1);
$l3 = $t6;
$t7 = (((int)(($l3 <= (0.0)))) === 0);
if ($t7) { break 1; }
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
$l1 = 4294967295;
break 3;
} while (false);
$l4 = 7;
do {
do {
do {
$t8 = ($l2 + 4294967288) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 1; } else { break 2; }
} while (false);
$l4 = 6;
break 2;
} while (false);
$l4 = $l2;
} while (false);
__storeI3216($l0 + 13, 0);
__storeI328($l0 + 12, $l4);
__storeF64($l0, $l3);
$t9 = __loadI32($l1 + 8);
__storeI32($l0 + 8, $t9);
} while (false);
$t10 = __loadI32($l1 + 16);
$l1 = $t10;
} while (false);
__storeI32($l0 + 16, $l1);
}
}
