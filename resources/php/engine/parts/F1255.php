<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1255 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = 0.0;
if ((($l0 <= (0.0)))) { goto B5; }
$l2 = 1.0;
if ((($l0 >= (1.0)))) { goto B5; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l0 < (0.7071067811865476)))) { goto B17; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l0 > (1.4142135623730951)))) === 0))) { goto B14; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3)))) { goto B13; }
$l0 = $l0 * (0.5);
$l3 = $l4;
continue 1;
}
B17:
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) >= ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3)))) { goto B12; }
$l0 = $l0 + $l0;
$l3 = $l4;
continue 1;
}
B14:
$l0 = namespace\__fdiv(($l0 + (-1.0)), ($l0 + (1.0)));
$t6 = $l0 + $l0;
$l0 = $l0 * $l0;
$l0 = $l1 * ((((float)($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3)) * (0.6931471805599453)) + ($t6 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (0.09090909090909091)) + (0.1111111111111111))) + (0.14285714285714285))) + (0.2))) + (0.3333333333333333))) + (1.0))));
$l4 = namespace\__sat_s32((F1256::run(namespace\__fdiv($l0, (0.6931471805599453)))));
$l0 = $l0 - (((float)($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4)) * (0.6931471805599453));
$l0 = ($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * (($l0 * ((namespace\__fdiv($l0, (362880.0))) + (2.48015873015873E-5))) + (0.0001984126984126984))) + (0.001388888888888889))) + (0.008333333333333333))) + (0.041666666666666664))) + (0.16666666666666666))) + (0.5))) + (1.0))) + (1.0);
$l3 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3) > namespace\__s32(0)))) { goto B51; }
$l3 = $l4 & ((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) >> (31 & 31)) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B55; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l0 = $l0 * (0.5);
continue 1;
}
B55:
$l2 = (namespace\f353($l0, 0.0, 1.0));
goto B5;
B51:
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = $l0 + $l0;
continue 1;
}
B13:
namespace\f45(73485446, 54);
namespace\__trap();
B12:
namespace\f45(73485446, 35);
namespace\__trap();
B5:
return $l2;
}
}
