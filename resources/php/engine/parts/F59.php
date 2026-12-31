<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F59 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = __loadI32($l1);
$l5 = $t2;
do {
do {
$t3 = F1442::run($l1);
$l6 = $t3;
$t4 = F1444::run($l1, $l6);
$l7 = $t4;
$t5 = __ltu64($l7, $l6);
if ($t5) { break 1; }
$t6 = !__ltu64(((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4), $l7);
if ($t6) { break 2; }
} while (false);
F41::run(1430623518, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1443::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 < -6917529027641081856)) ? $l1 : $l5) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l7, $l6), 2861247037);
$t7 = __loadI32($l2 + 12);
$l1 = $t7;
$t8 = __loadI64($l2 + 16);
$l3 = $t8;
$t9 = __loadI64($l2 + 24);
$l6 = $t9;
$t10 = __loadI32($l2 + 8);
__storeI32($l0, $t10);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
