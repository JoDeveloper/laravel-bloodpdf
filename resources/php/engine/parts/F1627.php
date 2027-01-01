<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1627 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
F285::run(($l4 + 8) & 0xFFFFFFFF, 96, $l3, 2795045457);
$t1 = __loadI32($l4 + 8);
$l5 = $t1;
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
} while (false);
__storeI64($l4 + 216, $l6);
__storeI64($l4 + 208, 0);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$t4 = F68::run(($l4 + 200) & 0xFFFFFFFF, 96, 2795045457);
__copy($__bloodpdfEngineM, $t4, $l2, 96);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, 0, 48);
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, $l1, 104);
$t5 = __loadI64($l4 + 216);
__storeI64($l4 + 144, $t5);
$t6 = __loadI64($l4 + 208);
__storeI64($l4 + 136, $t6);
$t7 = __loadI64($l4 + 200);
__storeI64($l4 + 128, $t7);
F1630::run($l0, ($l4 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
