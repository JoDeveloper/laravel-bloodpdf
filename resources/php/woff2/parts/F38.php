<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F38 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
$t1 = __loadI328U($l0);
$l2 = $t1;
$t2 = ($l2 < 192);
if ($t2) { break 1; }
do {
$t3 = ($l2 < 224);
if ($t3) { break 1; }
$t4 = ($l1 <= 2);
if ($t4) { break 4; }
$t5 = __loadI328U($l0 + 2);
__storeI328($l0 + 2, $t5 ^ 5);
$l1 = 3;
break 5;
} while (false);
do {
$t6 = ($l1 === 1);
if ($t6) { break 1; }
$t7 = __loadI328U($l0 + 1);
__storeI328($l0 + 1, $t7 ^ 32);
$s0 = 2;
return $s0;
} while (false);
F37::run(1, 1, 1052448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 1;
$t8 = (((($l2 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t8) { break 3; }
__storeI328($l0, $l2 & 95);
$s0 = 1;
return $s0;
} while (false);
F37::run(0, 0, 1052416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(2, $l1, 1052432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}
}
