<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F37 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
__storeI32($l3 + 12, $l1);
__storeI32($l3 + 8, $l0);
$l4 = 1 << (32 & 63);
__storeI64($l3 + 24, $l4 | ((($l3 + 8) & 0xFFFFFFFF)));
__storeI64($l3 + 16, $l4 | ((($l3 + 12) & 0xFFFFFFFF)));
F32::run(1048673, ($l3 + 16) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
