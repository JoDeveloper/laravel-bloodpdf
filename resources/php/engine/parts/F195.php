<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F195 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$t3 = !__ltu64($l2, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 8);
__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, ($t4 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
do {
$t5 = __loadI328U($l3 + 72);
$t6 = ($t5 < 2);
if ($t6) { break 1; }
F247::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 16) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l1, ($l3 + 72) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l0, $l1, 56);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
