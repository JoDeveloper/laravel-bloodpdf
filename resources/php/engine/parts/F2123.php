<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2123 {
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
$l3 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI32($l0 + 3620)) < 560))) { goto B17; }
$l4 = (namespace\__loadI64($l0 + 1624));
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l6 = (namespace\__loadI32($l0 + 1616));
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) !== 1))) { goto B17; }
F869::run($l3, ($l0 + 1472) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 3168, $l8);
$l9 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 3160, $l9);
namespace\__storeI32($l3 + 3156, (namespace\__loadI32($l3 + 4)));
$l10 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 3152, $l10);
$t11 = namespace\__loadI328U((($l7 + 27) & 0xFFFFFFFF));
if (((((F1165::run(($l3 + 3152) & 0xFFFFFFFF, $t11)) & 1) === 0))) { goto B44; }
if ((($l8 < 1))) { goto B17; }
namespace\f64(($l3 + 3152) & 0xFFFFFFFF);
goto B17;
B44:
$l11 = 0;
$l12 = (int)(($l8 < -6917529027641081856));
$l9 = namespace\__add64((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l9), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B55; }
$l10 = ($l12) ? (($l3 + 3152) & 0xFFFFFFFF) : $l10;
$t16 = ($l9 & 0xFFFFFFFF);
if ($t16 === 0) { goto B62; } elseif ($t16 === 1) { goto B61; } else { goto B62; }
B62:
if ((((namespace\__loadI3216U($l10)) !== 29282))) { goto B55; }
if ((($l8 < 1))) { goto B17; }
namespace\f64(($l3 + 3152) & 0xFFFFFFFF);
goto B17;
B61:
$l11 = (int)(((namespace\f21($l10, 1054162, 3)) === 0));
B55:
if ((($l8 < 1))) { goto B77; }
namespace\f64(($l3 + 3152) & 0xFFFFFFFF);
B77:
if (($l11)) { goto B17; }
$l10 = 0;
$t23 = namespace\__loadI64($l0 + 1424);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B85; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B85:
F561::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l10);
$l11 = (namespace\__loadI328U($l3 + 3059));
if ((($l11 < 19))) { goto B94; }
namespace\f860(($l3 + 24) & 0xFFFFFFFF);
goto B17;
B94:
if (((($l2 & 1) === 0))) { goto B102; }
$l8 = (namespace\__loadI64($l3 + 2616));
$t31 = namespace\__loadI64($l3 + 2608);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t31) === 0))) { goto B105; }
if (((namespace\__loadI328U($l0 + 3677)) & 1)) { goto B105; }
namespace\f860(($l3 + 24) & 0xFFFFFFFF);
goto B17;
B105:
namespace\__storeI328($l3 + 3111, 0);
namespace\__storeI328($l3 + 3060, 0);
B102:
$l2 = ($l7 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32($l2));
if ((($l2 === 4294967295))) { goto B121; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) === 1))) { goto B121; }
$l2 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B121:
if ((($l11 === 18))) { goto B139; }
if ((($l2 !== 4294967295))) { goto B142; }
if ((($l11 === 2))) { goto B138; }
B142:
namespace\__storeI328($l3 + 3059, 0);
B139:
if ((($l2 === 4294967295))) { goto B138; }
$t44 = namespace\__loadI32($l3 + 1352);
$t45 = namespace\__loadI64($l3 + 1360);
$t46 = namespace\__loadI64($l3 + 1368);
F928::run($t44, $t45, $t46);
namespace\__zero24($l3 + 1352);
if ((((namespace\__loadI328U($l3 + 360)) !== 1))) { goto B159; }
F916::run(($l3 + 360) & 0xFFFFFFFF);
B159:
namespace\__storeI64($l3 + 1496, 0);
namespace\__storeI328($l3 + 360, 0);
namespace\__storeI64($l3 + 1504, 0);
namespace\__storeI328($l3 + 1512, 0);
namespace\__storeI64($l3 + 1592, 0);
namespace\__storeI64($l3 + 1600, 0);
namespace\__storeI328($l3 + 3071, 0);
namespace\__storeI328($l3 + 3064, 0);
namespace\__storeI3216($l3 + 3062, 0);
namespace\__storeI64($l3 + 2952, 0);
namespace\__storeI328($l3 + 1608, 4);
if (((((((namespace\__loadI328U($l3 + 24)) + 4294967291) & 0xFFFFFFFF) & 255) > 1))) { goto B176; }
F1103::run(($l3 + 24) & 0xFFFFFFFF);
B176:
namespace\__storeI32($l3 + 3032, 0);
namespace\__storeI328($l3 + 24, 0);
B138:
$l2 = (namespace\f74(($l0 + 3320) & 0xFFFFFFFF, 8, 3707274973));
namespace\__storeI32($l2 + 4, $l10);
namespace\__storeI32($l2, $l1);
$t52 = namespace\__loadI328U($l0 + 3673);
$t53 = namespace\__loadI328U($l0 + 3677);
namespace\__storeI328($l0 + 3673, ($t52 | $t53) & 1);
$l6 = (F140::run($l0, ($l3 + 24) & 0xFFFFFFFF));
$l4 = (namespace\__loadI64($l0 + 1424));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B200; }
namespace\__store24($l3 + 3176, 0, $l4, $l2);
F586::run(($l3 + 3176) & 0xFFFFFFFF, $l4, $l4, 3707274973);
$l2 = (namespace\__loadI32($l3 + 3176));
$l4 = (namespace\__loadI64($l3 + 3184));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l3 + 3192)), $l4, $l2);
B200:
namespace\__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
B17:
$__bloodpdfEngineG0 = ($l3 + 3200) & 0xFFFFFFFF;
return;
B16:
namespace\f48(488982825, 13);
namespace\__trap();
B15:
namespace\f48(1853637486, 183);
namespace\__trap();
B14:
namespace\f48(1853637486, 9);
namespace\__trap();
}
}
