<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2034 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$l4 = __mul64($l2, 3);
$l5 = __add64($l4, 3);
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$t2 = !__ltu64(((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1), $l5);
if ($t2) { break 1; }
F48::run(1174235274, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F531::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l5, 0, 2348470549);
$t3 = __loadI32($l3 + 12);
$l1 = $t3;
$t4 = __loadI64($l3 + 16);
$l2 = $t4;
$t5 = __loadI64($l3 + 24);
$l4 = $t5;
$t6 = __loadI32($l3 + 8);
__storeI32($l0, $t6);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
