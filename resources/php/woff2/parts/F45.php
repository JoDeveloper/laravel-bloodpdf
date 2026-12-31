<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F45 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
do {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$l3 = (__s32($l2) >> (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l3 >= $l1);
if ($t1) { break 2; }
$t2 = __loadI32((($l0 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t2 >> ((($l2 << (3 & 31)) & 0xFFFFFFFF) & 31);
return $s0;
} while (false);
$l0 = 0;
do {
$t3 = ($l2 > 24);
if ($t3) { break 1; }
$t4 = __loadI328U($l2 + 1065372);
$l0 = $t4;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F37::run($l3, $l1, 1050704);
throw new \RuntimeException('wasm trap: unreachable');
}
}
