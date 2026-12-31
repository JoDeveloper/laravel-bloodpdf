<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F117 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
do {
do {
$l2 = $l2 & 255;
$t0 = ($l2 > 63);
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + $l2) & 0xFFFFFFFF) + 84);
$l2 = $t1;
$t2 = __loadI328U($l1 + 214);
$t3 = ($l2 >= $t2);
if ($t3) { break 1; }
$l2 = __mul32($l2, 41);
$l3 = ($l2 + 41) & 0xFFFFFFFF;
$t4 = __loadI32($l1 + 16);
$l4 = $t4;
$t5 = ($l3 > $l4);
if ($t5) { break 3; }
$t6 = __loadI32($l1 + 12);
$l4 = ($t6 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = 1;
$l3 = 0;
do {
do {
$t7 = __loadI32($l1);
$t8 = $t7;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 1; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
$t9 = __loadI32($l1 + 8);
$l3 = $t9;
$t10 = __loadI32($l1 + 4);
$l2 = $t10;
} while (false);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l2);
__storeI32($l0 + 4, 41);
__storeI32($l0, $l4);
return;
} while (false);
__storeI32($l0, 0);
return;
} while (false);
F37::run($l2, 64, 1191236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l2, $l3, $l4, 1191252);
throw new \RuntimeException('wasm trap: unreachable');
}
}
