<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F23 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
do {
do {
$t0 = ($l0 > $l2);
if ($t0) { break 1; }
$t1 = ($l1 > $l2);
if ($t1) { break 2; }
$l5 = 1 << (32 & 63);
$t2 = ($l0 <= $l1);
if ($t2) { break 3; }
__storeI32($l4 + 8, $l0);
__storeI32($l4 + 12, $l1);
__storeI64($l4 + 24, $l5 | ((($l4 + 12) & 0xFFFFFFFF)));
__storeI64($l4 + 16, $l5 | ((($l4 + 8) & 0xFFFFFFFF)));
F32::run(1048633, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4 + 8, $l0);
__storeI32($l4 + 12, $l2);
$l5 = 1 << (32 & 63);
__storeI64($l4 + 24, $l5 | ((($l4 + 12) & 0xFFFFFFFF)));
__storeI64($l4 + 16, $l5 | ((($l4 + 8) & 0xFFFFFFFF)));
F32::run(1048728, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4 + 8, $l1);
__storeI32($l4 + 12, $l2);
$l5 = 1 << (32 & 63);
__storeI64($l4 + 24, $l5 | ((($l4 + 12) & 0xFFFFFFFF)));
__storeI64($l4 + 16, $l5 | ((($l4 + 8) & 0xFFFFFFFF)));
F32::run(1048785, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4 + 8, $l1);
__storeI32($l4 + 12, $l2);
__storeI64($l4 + 24, $l5 | ((($l4 + 12) & 0xFFFFFFFF)));
__storeI64($l4 + 16, $l5 | ((($l4 + 8) & 0xFFFFFFFF)));
F32::run(1048785, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
