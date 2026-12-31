<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F43 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = __loadI32($l0 + 4);
$l2 = $t0;
$t1 = ($l2 < 3);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$t3 = __loadI32($t2 + 8);
$l1 = ($t3 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = __loadI32($l0 + 12);
$l2 = $t4;
$t5 = ($l1 >= $l2);
if ($t5) { break 2; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$t6 = ($l3 < $l2);
if ($t6) { break 3; }
F37::run($l3, $l2, 1050944);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(2, $l2, 1050912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l1, $l2, 1050928);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = __loadI32($l0 + 8);
$l0 = $t7;
$t8 = __loadI328U((($l0 + $l3) & 0xFFFFFFFF));
$t9 = __loadI328U((($l0 + $l1) & 0xFFFFFFFF));
return (($t8 << (8 & 31)) & 0xFFFFFFFF) | $t9;
}
}
