<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F67 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
$t0 = __loadI64($l0);
$l2 = $t0;
__storeI32($l1 + 12, $l0);
__storeI64($l1 + 4, $l2);
F79::run(($l1 + 4) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
}
}
