<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2552 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2553::run($l4, $l0, $l1, $l3);
$t0 = __loadI64($l4);
$l0 = $t0;
do {
$t1 = __loadI64($l4 + 8);
$l5 = $t1;
$t2 = F2549::run($l5, $l2);
$l1 = $t2;
$t3 = ($l1 !== 0);
if ($t3) { break 1; }
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = __loadI64(0 + 1296808);
__storeI64(0 + 1296808, __add64($t4, $l5));
__storeI64((((($l1 & 0xFFFFFFFF)) + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
}
}
