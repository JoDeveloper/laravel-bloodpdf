<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F104 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
do {
do {
$t0 = ($l5 !== (($l1 + 4294967295) & 0xFFFFFFFF));
if ($t0) { break 1; }
$t1 = __loadI3216U($l0 + 94);
$l1 = $t1;
$t2 = ($l1 >= 11);
if ($t2) { break 2; }
$l5 = ($l1 + 1) & 0xFFFFFFFF;
__storeI3216($l0 + 94, $l5);
$l1 = ($l0 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l1 + 48, $l3);
__storeI32($l1 + 4, $l2);
__storeI32((($l0 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 96, $l4);
__storeI3216($l4 + 92, $l5);
__storeI32($l4, $l0);
return;
} while (false);
F26::run(1191364, 48, 1191412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1191316, 32, 1191428);
throw new \RuntimeException('wasm trap: unreachable');
}
}
