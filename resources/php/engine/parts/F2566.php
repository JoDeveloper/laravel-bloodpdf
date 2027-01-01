<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2566 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
do {
do {
$t0 = (((int)((($l1 & 7) === 0))) === 0);
if ($t0) { break 1; }
$t1 = F2570::run($l4);
$l6 = $t1;
$t2 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$t3 = F2562::run($l1, $l3, $l2, $l6, 1, 16, $l5);
$l1 = $t3;
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l1);
return;
} while (false);
F24::run(19, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
