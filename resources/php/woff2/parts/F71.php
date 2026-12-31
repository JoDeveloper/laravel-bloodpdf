<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F71 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l3 = 0;
$l3 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
__storeI32($l3 + 4, $l1);
__storeI32($l3, $l0);
__storeI64($l3 + 8, (2 << (32 & 63)) | $l3);
F32::run(1048838, ($l3 + 8) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
