<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F20 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
do {
do {
$t0 = __loadI32($l0);
$t1 = __loadI32($l0 + 8);
$l2 = $t1;
$t2 = ($t0 <= $l2);
if ($t2) { break 1; }
F65::run(($l1 + 8) & 0xFFFFFFFF, $l0, $l2, 1, 1);
$t3 = __loadI32($l1 + 8);
$l0 = $t3;
$t4 = ($l0 !== 4294967295);
if ($t4) { break 2; }
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t5 = __loadI32($l1 + 12);
F7::run($l0, $t5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
