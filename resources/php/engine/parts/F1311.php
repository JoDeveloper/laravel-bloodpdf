<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1311 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 688;
do {
do {
$t0 = (($l1 & 255) < 64);
if ($t0) { break 1; }
$t1 = (__s32((__s8_32($l1 & 255))) < __s32(64));
if ($t1) { break 2; }
$l1 = ($l1 + 4294967232) & 0xFFFFFFFF;
$l2 = 696;
} while (false);
$t2 = __loadI64((($l0 + $l2) & 0xFFFFFFFF));
$s0 = ((__shru64($t2, ($l1 & 255))) & 0xFFFFFFFF);
return $s0;
} while (false);
F47::run(1602890015, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
