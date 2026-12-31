<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F81 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = __loadI32($l0);
$l1 = $t0;
$t1 = (__s32($l1) < __s32(1));
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 4);
$l2 = $t2;
$t3 = __loadI32((($l2 + 4294967292) & 0xFFFFFFFF));
$l0 = $t3;
$l3 = $l0 & 4294967288;
$l0 = $l0 & 3;
$t4 = ($l3 < (((($l0) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t4) { break 2; }
do {
$t5 = ($l0 === 0);
if ($t5) { break 1; }
$t6 = ($l3 > (($l1 + 39) & 0xFFFFFFFF));
if ($t6) { break 4; }
} while (false);
F25::run($l2);
} while (false);
return;
} while (false);
F26::run(1053684, 46, 1053732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1053748, 46, 1053796);
throw new \RuntimeException('wasm trap: unreachable');
}
}
