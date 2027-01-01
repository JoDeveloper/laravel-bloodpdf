<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F978 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F97::run(($l3 + 24) & 0xFFFFFFFF, $l2 << (1 & 63));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$t1 = __loadI32($l1);
$l4 = $t1;
F979::run(($l3 + 24) & 0xFFFFFFFF, (($l4 < 1114112)) ? ((((($l4 + 4294909952) & 0xFFFFFFFF) < 4294965248)) ? $l4 : 65533) : 65533);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run($l3, ($l3 + 24) & 0xFFFFFFFF);
$t2 = __loadI32($l3 + 4);
$l1 = $t2;
$t3 = __loadI64($l3 + 8);
$l2 = $t3;
$t4 = __loadI64($l3 + 16);
$l5 = $t4;
$t5 = __loadI32($l3);
__storeI32($l0, $t5);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
