<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F24 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = __loadI32((($l0 + 4294967292) & 0xFFFFFFFF));
$l3 = $t0;
$l4 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t1 = ($l4 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = ($l4 > (($l1 + 39) & 0xFFFFFFFF));
if ($t3) { break 3; }
} while (false);
F25::run($l0);
return;
} while (false);
F26::run(1053684, 46, 1053732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1053748, 46, 1053796);
throw new \RuntimeException('wasm trap: unreachable');
}
}
