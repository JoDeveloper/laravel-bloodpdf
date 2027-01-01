<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1809 {
public static function run($l0, $l1) {
$l4 = 0;
$l2 = 1000000000;
$l3 = $l1 & 255;
if ((($l3 === 1))) { goto B5; }
$l2 = 0;
if ((($l3 === 0))) { goto B5; }
if ((($l0 <= (0.0)))) { goto B5; }
$l4 = namespace\__mul64((namespace\__s32((namespace\__sat_s32(((F1555::run($l0)) * (100.0)))))), 10);
$l3 = ($l4 & 0xFFFFFFFF);
if (((((((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF)) !== ((($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3) >> (31 & 31)) & 0xFFFFFFFF)))) { goto B4; }
$l2 = (namespace\__loadI32(((($l1 & 255) << (2 & 31)) & 0xFFFFFFFF) + 1244776));
$t6 = (int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)));
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
if ((($t6 !== ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3))))))) { goto B3; }
B5:
$s0 = $l2;
return $s0;
B4:
namespace\f45(716074498, 23);
namespace\__trap();
B3:
namespace\f45(716074498, 35);
namespace\__trap();
}
}
