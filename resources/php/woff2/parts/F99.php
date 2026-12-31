<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F99 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$t0 = F100::run();
$l3 = $t0;
__storeI32($l3 + 96, $l1);
__storeI3216($l3 + 94, 0);
__storeI32($l3, 0);
do {
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
__storeI3216($l1 + 92, 0);
__storeI32($l1, $l3);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l3);
return;
} while (false);
F70::run(1053920);
throw new \RuntimeException('wasm trap: unreachable');
}
}
