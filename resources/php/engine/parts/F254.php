<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F254 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI32($l0 + 92);
$l3 = $t0;
$t1 = ($l3 !== 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$l4 = $t2;
F968::run(($l2 + 16) & 0xFFFFFFFF);
$l3 = ($l4 & 0xFFFFFFFF);
$t3 = __loadI32($l1);
$l5 = $t3;
do {
$t4 = __loadI64($l1 + 16);
$l6 = $t4;
$t5 = __ltu64($l4, $l6);
if ($t5) { break 1; }
F180::run($l2, $l5, $l4, $l6, 672, 2699387437);
$t6 = __loadI32($l2);
$l5 = $t6;
$t7 = __loadI64($l2 + 8);
$l6 = $t7;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l6);
__storeI32($l1, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32($l3, 672))) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 672);
__storeI32($l0 + 92, $l3);
__storeI64($l1 + 8, __add64($l4, 1));
$l4 = $l4 & 4294967295;
break 2;
} while (false);
$l4 = $l3;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 688) & 0xFFFFFFFF;
return $l4;
}
}
