<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2127 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 >= 256))) { goto B16; }
$l4 = 4294967295;
$l5 = (namespace\__loadI64($l0 + 1624));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B20:
$l6 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B16; }
$l8 = $l4;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B39; }
$l2 = ((namespace\__loadI32($l0 + 1616)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 26) & 0xFFFFFFFF))) !== 1))) { goto B35; }
F869::run($l3, $l6, $l4);
$l9 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 40, $l9);
$l10 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 32, $l10);
namespace\__storeI32($l3 + 28, (namespace\__loadI32($l3 + 4)));
$l11 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 24, $l11);
if (((F1353::run(($l3 + 24) & 0xFFFFFFFF)) & 1)) { goto B60; }
$l1 = 0;
$t16 = namespace\__loadI64($l0 + 1424);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B65; }
$l1 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B65:
$t20 = namespace\__loadI64($l0 + 264);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B38; }
$l1 = ((namespace\__loadI32($l0 + 256)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l1 + 3035));
if ((($l12 === 20))) { goto B79; }
$t26 = ((namespace\__loadI328U($l1 + 3036)) + 4294967294) & 0xFFFFFFFF;
if ($t26 === 0) { goto B78; } elseif ($t26 === 1) { goto B77; } else { goto B76; }
B79:
if ((($l9 >= 1))) { goto B36; }
goto B35;
B78:
if ((($l9 >= 1))) { goto B36; }
goto B35;
B77:
if ((($l9 >= 1))) { goto B36; }
goto B35;
B76:
if ((((namespace\__loadI328U($l1 + 3087)) === 0))) { goto B102; }
if ((($l9 >= 1))) { goto B36; }
goto B35;
B102:
if ((($l12 !== 2))) { goto B37; }
$l13 = (int)(($l9 < -6917529027641081856));
$l8 = namespace\__add64((($l13) ? (((($l9 >> 56) & 255)) & 31) : $l10), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B112; }
$l13 = ($l13) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
$t35 = ($l8 & 0xFFFFFFFF);
if ($t35 === 0) { goto B119; } elseif ($t35 === 1) { goto B118; } else { goto B119; }
B119:
if ((((namespace\__loadI3216U($l13)) === 29282))) { goto B37; }
goto B112;
B118:
if ((((namespace\f21($l13, 1054162, 3)) === 0))) { goto B37; }
B112:
$t40 = namespace\__loadI328U((($l2 + 27) & 0xFFFFFFFF));
if (((F1165::run(($l3 + 24) & 0xFFFFFFFF, $t40)) & 1)) { goto B37; }
if ((($l9 < 1))) { goto B136; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B136:
$l11 = 1;
if (((F2127::run($l0, $l4, $l7)) & 1)) { goto B15; }
goto B35;
B60:
if ((($l9 < 1))) { goto B35; }
goto B36;
B39:
namespace\f48(984865849, 22);
namespace\__trap();
B38:
namespace\f48(984865849, 40);
namespace\__trap();
B37:
if (((F1202::run($l12)) & 1)) { goto B161; }
$l4 = (int)(($l9 < -6917529027641081856));
$l8 = namespace\__add64((($l4) ? (((($l9 >> 56) & 255)) & 31) : $l10), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B158; }
$l4 = ($l4) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
$t50 = ($l8 & 0xFFFFFFFF);
if ($t50 === 0) { goto B160; } elseif ($t50 === 1) { goto B159; } else { goto B160; }
B161:
if ((($l9 >= 1))) { goto B36; }
goto B35;
B160:
if ((((namespace\__loadI3216U($l4)) === 29282))) { goto B157; }
goto B158;
B159:
if (((namespace\f21($l4, 1054162, 3)))) { goto B158; }
if ((($l9 >= 1))) { goto B36; }
goto B35;
B158:
$l4 = (F1228::run(($l3 + 24) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B191; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B191:
$l11 = 1;
if (((($l4 & 1) === 0))) { goto B15; }
if ((((namespace\__loadI328U($l1 + 3035)) === 0))) { goto B15; }
goto B35;
B157:
if ((($l9 < 1))) { goto B35; }
B36:
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B35:
$l4 = (namespace\__loadI32((($l2 + 8) & 0xFFFFFFFF)));
continue 1;
}
B16:
$l11 = 0;
B15:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l11;
}
}
