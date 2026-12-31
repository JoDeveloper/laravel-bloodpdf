<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F44 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
$t1 = __loadI328S($l0);
$l4 = $t1;
$t2 = (__s32($l4) > __s32(4294967295));
if ($t2) { break 1; }
$l5 = 1;
do {
do {
do {
$t3 = ($l4 < 4294967232);
if ($t3) { break 1; }
$l3 = (((($l3 & 32767) - ($l3 & 32768)) & 0xFFFFFFFF) + 16777216) & 0xFFFFFFFF;
$l6 = $l4 & 255;
do {
$t4 = ($l4 > 4294967263);
if ($t4) { break 1; }
$t5 = ($l2 < 2);
if ($t5) { break 2; }
$t6 = ($l1 === 1);
if ($t6) { break 7; }
$t7 = __loadI328U($l0 + 1);
$l4 = $t7;
$l1 = ((((($l6 << (6 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + ($l4 & 63)) & 0xFFFFFFFF;
__storeI328($l0 + 1, ($l1 & 63) | ($l4 & 192));
__storeI328($l0, (($l1 >> (6 & 31)) & 31) | 192);
$s0 = 2;
return $s0;
} while (false);
do {
$t8 = ($l4 > 4294967279);
if ($t8) { break 1; }
$l5 = $l2;
$t9 = ($l2 < 3);
if ($t9) { break 2; }
$t10 = ($l1 < 3);
if ($t10) { break 4; }
$t11 = __loadI328U($l0 + 2);
$l4 = $t11;
$l1 = ((((($l6 << (12 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + ($l4 & 63)) & 0xFFFFFFFF;
__storeI328($l0 + 2, ($l1 & 63) | ($l4 & 192));
$t12 = __loadI328U($l0 + 1);
$l4 = $t12;
$l1 = ($l1 + ((($l4 & 63) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l0 + 1, (($l1 >> (6 & 31)) & 63) | ($l4 & 192));
__storeI328($l0, (($l1 >> (12 & 31)) & 15) | 224);
$s0 = 3;
return $s0;
} while (false);
$t13 = ($l4 > 4294967287);
if ($t13) { break 1; }
$l5 = $l2;
$t14 = ($l2 < 4);
if ($t14) { break 1; }
$t15 = ($l1 < 4);
if ($t15) { break 2; }
$t16 = __loadI328U($l0 + 3);
$l4 = $t16;
$l1 = ((((($l6 << (18 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + ($l4 & 63)) & 0xFFFFFFFF;
__storeI328($l0 + 3, ($l1 & 63) | ($l4 & 192));
$t17 = __loadI328U($l0 + 2);
$l4 = $t17;
$l1 = ($l1 + ((($l4 & 63) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l0 + 2, (($l1 >> (6 & 31)) & 63) | ($l4 & 192));
$t18 = __loadI328U($l0 + 1);
$l4 = $t18;
$l1 = ($l1 + ((($l4 & 63) << (12 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l0 + 1, (($l1 >> (12 & 31)) & 63) | ($l4 & 192));
__storeI328($l0, (($l1 >> (18 & 31)) & 7) | 240);
$l5 = 4;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F37::run(3, $l1, 1051120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(2, $l1, 1051136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, (($l4 + $l3) & 0xFFFFFFFF) & 127);
$s0 = 1;
return $s0;
} while (false);
F37::run(0, 0, 1051104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(1, 1, 1051152);
throw new \RuntimeException('wasm trap: unreachable');
}
}
