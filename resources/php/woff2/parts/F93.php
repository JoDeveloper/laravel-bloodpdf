<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F93 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$t0 = __loadI32($l1 + 4);
$l2 = $t0;
$t1 = __loadI32($l1);
$l3 = $t1;
do {
$t2 = F1::run(8);
$l1 = $t2;
$t3 = $l1;
if ($t3) { break 1; }
F10::run(4, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l1 + 4, $l2);
__storeI32($l1, $l3);
__storeI32($l0 + 4, 1053872);
__storeI32($l0, $l1);
}
}
