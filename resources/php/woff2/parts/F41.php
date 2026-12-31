<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F41 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$t0 = __loadI32($l0 + 4);
$l2 = $t0;
do {
$t1 = __loadI32($l0);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 8);
F23::run($l2, $t3, $l1, 1052256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l2, $l1, 1052256);
throw new \RuntimeException('wasm trap: unreachable');
}
}
