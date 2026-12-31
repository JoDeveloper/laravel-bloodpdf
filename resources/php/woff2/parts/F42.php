<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F42 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI32($l1 + 4);
$l3 = $t0;
$l4 = ((($l2 & 254) >> (1 & 31)) + 5) & 0xFFFFFFFF;
$t1 = ($l3 <= $l4);
if ($t1) { break 1; }
do {
$t2 = __loadI32($l1);
$l3 = $t2;
$t3 = __loadI32((($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t4 = __loadI32($l3 + 12);
$l2 = ((($t3 >> ((($l2 << (4 & 31)) & 0xFFFFFFFF) & 31)) & 65535) + $t4) & 0xFFFFFFFF;
$t5 = __loadI32($l1 + 12);
$l4 = $t5;
$t6 = ($l2 >= $l4);
if ($t6) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = __loadI32($l1 + 8);
$l5 = $t7;
$t8 = __loadI328U((($l5 + $l2) & 0xFFFFFFFF));
$l6 = $t8;
$l1 = ($l3 + $l6) & 0xFFFFFFFF;
$t9 = ($l1 <= $l2);
if ($t9) { break 3; }
$t10 = ($l1 > $l4);
if ($t10) { break 3; }
__storeI32($l0 + 4, $l6);
__storeI32($l0, ($l5 + $l3) & 0xFFFFFFFF);
return;
} while (false);
F37::run($l2, $l4, 1050976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l4, $l3, 1050960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l3, $l1, $l4, 1050992);
throw new \RuntimeException('wasm trap: unreachable');
}
}
