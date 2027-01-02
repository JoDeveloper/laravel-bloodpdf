<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1615 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = $l2 >> (16 & 31);
if (((($l1 & 255) === 0))) { goto B7; }
$l4 = $l1 >> (8 & 31);
if (((($l4 & 255) === 0))) { goto B7; }
$l5 = (namespace\__loadI64((($l0 + 1432) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B7; }
$l4 = (($l4 & 255) + 4294967264) & 0xFFFFFFFF;
if (((($l4 & 255) !== $l4))) { goto B19; }
$l1 = (($l1 & 255) + 4294967264) & 0xFFFFFFFF;
if (((($l1 & 255) !== $l1))) { goto B18; }
$l6 = namespace\__add64((namespace\__mul64(($l4 & 255), 95)), ($l1 & 255));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B17; }
$l1 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 1424)) + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B6; }
if ((($l1 === 32768))) { goto B5; }
$t11 = namespace\__loadI3216U($l0 + 768);
$s0 = namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l1 & 65535)))) * (1000.0)), ((float)$t11));
return $s0;
B19:
namespace\f45(2050405075, 41);
namespace\__trap();
B18:
namespace\f45(2050405075, 46);
namespace\__trap();
B17:
namespace\f48(2050405075, 35);
namespace\__trap();
B7:
$l5 = (namespace\__loadI64((($l0 + 1456) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B5; }
$l1 = ((((($l3 * 97) & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) & 255;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B53; }
if ((($l2 === 0))) { goto B5; }
$l1 = ((namespace\__loadI32($l0 + 1448)) + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l1)) !== $l2))) { goto B5; }
$l2 = (namespace\__loadI32($l1 + 4));
if ((($l2 === 0))) { goto B6; }
$t21 = namespace\__loadI3216U($l0 + 768);
$s0 = namespace\__fdiv((((float)($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)) * (1000.0)), ((float)$t21));
return $s0;
B53:
namespace\f48(2050405075, 83);
namespace\__trap();
B6:
$s0 = 0.0;
return $s0;
B5:
return (F1316::run($l0, $l3, $l2));
}
}
