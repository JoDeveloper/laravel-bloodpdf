<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F32 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l3 = 0;
$l3 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
__storeI32($l3 + 16, $l1);
__storeI32($l3 + 12, $l0);
__storeI3216($l3 + 28, 1);
__storeI32($l3 + 24, $l2);
__storeI32($l3 + 20, ($l3 + 12) & 0xFFFFFFFF);
F67::run(($l3 + 20) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
}
}
