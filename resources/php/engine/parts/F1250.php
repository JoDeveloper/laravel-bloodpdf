<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1250 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = 0.0;
do {
$t0 = ($l0 <= (0.0));
if ($t0) { break 1; }
$l2 = 1.0;
$t1 = ($l0 >= (1.0));
if ($t1) { break 1; }
$l3 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l0 < (0.7071067811865476));
if ($t2) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = (((int)(($l0 > (1.4142135623730951)))) === 0);
if ($t3) { break 4; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t4 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3));
if ($t4) { break 5; }
$l0 = $l0 * (0.5);
$l3 = $l4;
continue 1;
}
} while (false);
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t5 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) >= ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3));
if ($t5) { break 4; }
$l0 = $l0 + $l0;
$l3 = $l4;
continue 1;
}
} while (false);
$l0 = __fdiv(($l0 + (-1.0)), ($l0 + (1.0)));
$t6 = $l0 + $l0;
$l0 = $l0 * $l0;
$l0 = $l1 * ((((float)($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3)) * (0.6931471805599453)) + ($t6 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (0.09090909090909091)) + (0.1111111111111111))) + (0.14285714285714285))) + (0.2))) + (0.3333333333333333))) + (1.0))));
$t7 = F1251::run(__fdiv($l0, (0.6931471805599453)));
$l4 = __sat_s32($t7);
$l0 = $l0 - (((float)($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4)) * (0.6931471805599453));
$l0 = ($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * ((__fdiv($l0, (362880.0))) + (2.48015873015873E-5))) + (0.0001984126984126984))) + (0.001388888888888889))) + (0.008333333333333333))) + (0.041666666666666664))) + (0.16666666666666666))) + (0.5))) + (1.0))) + (1.0);
$l3 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3) > __s32(0));
if ($t8) { break 1; }
$l3 = $l4 & ((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) >> (31 & 31)) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l0 = $l0 * (0.5);
continue 1;
}
} while (false);
$t10 = F372::run($l0, 0.0, 1.0);
$l2 = $t10;
break 5;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = $l0 + $l0;
continue 1;
}
} while (false);
F45::run(73485446, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(73485446, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
}
}
