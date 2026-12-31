<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F15 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l2 = 1;
$l1 = 0;
break 2;
} while (false);
$t1 = F1::run($l1);
$l2 = $t1;
$t2 = $l2;
if ($t2) { break 1; }
F7::run(1, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 8, 0);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l1);
}
}
