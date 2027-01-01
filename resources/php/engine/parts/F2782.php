<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2782 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2566::run($l4, $l2, $l3);
$t0 = __loadI64($l4 + 8);
$l3 = $t0;
$t1 = __loadI64($l4);
$l5 = $t1;
F2564::run($l5, $l1, $l2);
do {
$t2 = ($l3 < -6917529027641081856);
if ($t2) { break 1; }
$t3 = ((((int)(__ltu64(2147483647, $l2))) | ((int)(($l3 > 2147483647)))) === 0);
if ($t3) { break 1; }
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
