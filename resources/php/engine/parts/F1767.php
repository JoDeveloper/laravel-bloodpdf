<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l2 + 136);
$t1 = __ltu64($l1, $t0);
if ($t1) { break 1; }
F48::run(389174018, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l2 + 128);
$l1 = ($t2 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t3 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
__storeI64($l0, $t3);
$t4 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
__storeI64($l0 + 8, $t4);
$t5 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
__storeI64($l0 + 16, $t5);
$t6 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
__storeI64($l0 + 24, $t6);
}
}
