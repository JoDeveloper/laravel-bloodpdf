<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F134 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
__storeI64($l2 + 8, 120259084300);
__storeI64($l2, 17179869184);
__storeI64($l2 + 24, 1821066133732);
__storeI64($l2 + 16, 541165879369);
do {
do {
$t0 = ($l1 > 3);
if ($t0) { break 1; }
$l3 = (1 << ($l1 & 31)) & 0xFFFFFFFF;
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = __loadI32((($l2 + $l1) & 0xFFFFFFFF));
$l4 = $t1;
$t2 = ($l0 < $l4);
if ($t2) { break 1; }
$t3 = __loadI32((((($l2 + 16) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l1 = $t3;
do {
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
$t4 = ($l0 > $l3);
if ($t4) { break 1; }
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
break 4;
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
break 3;
} while (false);
$t5 = __loadI32((((($l2 + 16) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l1 = ((($l3 + $l0) & 0xFFFFFFFF) + $t5) & 0xFFFFFFFF;
break 2;
} while (false);
F37::run($l1, 4, 1191460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfWoff2G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}
}
