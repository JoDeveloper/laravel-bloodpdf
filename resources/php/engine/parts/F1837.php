<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1837 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l6 = __add64($l6, 1);
$l5 = ($l5 + 72) & 0xFFFFFFFF;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t0 = (((int)(($l6 === 0))) === 0);
if ($t0) { break 1; }
$l5 = 0;
break 3;
} while (false);
$t1 = __loadI32($l5);
$l9 = $t1;
$l10 = ($l5 + 96) & 0xFFFFFFFF;
$l5 = $l10;
$t2 = ($l9 !== $l1);
if ($t2) { continue 1; }
break;
}
$l5 = ($l10 + 4294967128) & 0xFFFFFFFF;
$t3 = __loadI32($l5 + 76);
$t4 = __loadI32($l5 + 80);
F1849::run($l7, $l2, $l3, $l4, ((float)$t3) * (0.75), ((float)$t4) * (0.75));
$t5 = __loadF64($l7);
$l4 = $t5;
$t6 = __loadF64($l7 + 8);
$l3 = $t6;
__storeI328((($l0 + 51) & 0xFFFFFFFF), 0);
__storeI3216($l0 + 49, 0);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__storeI32($l0 + 52, $l1);
$l5 = 1;
__storeI328($l0 + 48, 1);
__storeF64($l0 + 40, $l3);
__storeF64($l0 + 32, $l4);
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
