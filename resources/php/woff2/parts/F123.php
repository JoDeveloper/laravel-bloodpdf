<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F123 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
do {
do {
$t0 = __loadI32($l1);
$t1 = __loadI32($l1 + 8);
$l3 = $t1;
$t2 = ($t0 <= $l3);
if ($t2) { break 1; }
F65::run(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 4, 4);
$t3 = __loadI32($l2 + 8);
$l3 = $t3;
$t4 = ($l3 !== 4294967295);
if ($t4) { break 2; }
$t5 = __loadI32($l1 + 8);
$l3 = $t5;
} while (false);
__storeI32($l0 + 4, $l3);
$t6 = __loadI32($l1 + 4);
__storeI32($l0, $t6);
$__bloodpdfWoff2G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t7 = __loadI32($l2 + 12);
F7::run($l3, $t7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
