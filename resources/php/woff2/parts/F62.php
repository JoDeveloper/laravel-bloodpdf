<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F62 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
__storeI32($l1 + 12, 1);
__storeI32($l1 + 4, 1);
__storeI32($l1 + 8, $l0);
__storeI32($l1, ($l0 + 4) & 0xFFFFFFFF);
F32::run(1048576, $l1, 1053196);
throw new \RuntimeException('wasm trap: unreachable');
}
}
