<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2126 {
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
if ((((namespace\__loadI32($l0 + 4644)) < 560))) { goto B17; }
$l4 = (namespace\__loadI64($l0 + 2648));
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l6 = (namespace\__loadI32($l0 + 2640));
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) !== 1))) { goto B17; }
F872::run($l3, ($l0 + 2496) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 3168, $l8);
$l9 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 3160, $l9);
namespace\__storeI32($l3 + 3156, (namespace\__loadI32($l3 + 4)));
$l10 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 3152, $l10);
$t11 = namespace\__loadI328U((($l7 + 27) & 0xFFFFFFFF));
if (((((F1169::run(($l3 + 3152) & 0xFFFFFFFF, $t11)) & 1) === 0))) { goto B44; }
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
$l11 = (int)(((namespace\f21($l10, 1054204, 3)) === 0));
B55:
if ((($l8 < 1))) { goto B77; }
namespace\f64(($l3 + 3152) & 0xFFFFFFFF);
B77:
if (($l11)) { goto B17; }
$l10 = 0;
$t23 = namespace\__loadI64($l0 + 2432);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B85; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B85:
$l12 = ($l0 + 472) & 0xFFFFFFFF;
F544::run(($l3 + 24) & 0xFFFFFFFF, $l12, $l10);
$l11 = (namespace\__loadI328U($l3 + 3059));
if ((($l11 < 19))) { goto B95; }
namespace\f854(($l3 + 24) & 0xFFFFFFFF);
goto B17;
B95:
if (((($l2 & 1) === 0))) { goto B103; }
$l8 = (namespace\__loadI64($l3 + 2616));
$t31 = namespace\__loadI64($l3 + 2608);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t31) === 0))) { goto B106; }
if (((namespace\__loadI328U($l0 + 4701)) & 1)) { goto B106; }
namespace\f854(($l3 + 24) & 0xFFFFFFFF);
goto B17;
B106:
namespace\__storeI328($l3 + 3111, 0);
namespace\__storeI328($l3 + 3060, 0);
B103:
$l2 = ($l7 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32($l2));
if ((($l2 === 4294967295))) { goto B122; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) === 1))) { goto B122; }
$l2 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B122:
if ((($l11 === 18))) { goto B140; }
if ((($l2 !== 4294967295))) { goto B143; }
if ((($l11 === 2))) { goto B139; }
B143:
namespace\__storeI328($l3 + 3059, 0);
B140:
if ((($l2 === 4294967295))) { goto B139; }
$t44 = namespace\__loadI32($l3 + 1352);
$t45 = namespace\__loadI64($l3 + 1360);
$t46 = namespace\__loadI64($l3 + 1368);
F931::run($t44, $t45, $t46);
namespace\__zero24($l3 + 1352);
if ((((namespace\__loadI328U($l3 + 360)) !== 1))) { goto B160; }
F919::run(($l3 + 360) & 0xFFFFFFFF);
B160:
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
if (((((((namespace\__loadI328U($l3 + 24)) + 4294967291) & 0xFFFFFFFF) & 255) > 1))) { goto B177; }
F1106::run(($l3 + 24) & 0xFFFFFFFF);
B177:
namespace\__storeI32($l3 + 3032, 0);
namespace\__storeI328($l3 + 24, 0);
B139:
$l2 = (namespace\f74(($l0 + 4344) & 0xFFFFFFFF, 8, 3707274973));
namespace\__storeI32($l2 + 4, $l10);
namespace\__storeI32($l2, $l1);
$t52 = namespace\__loadI328U($l0 + 4697);
$t53 = namespace\__loadI328U($l0 + 4701);
namespace\__storeI328($l0 + 4697, ($t52 | $t53) & 1);
$l6 = (F140::run($l12, ($l3 + 24) & 0xFFFFFFFF));
$l4 = (namespace\__loadI64($l0 + 2432));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B201; }
namespace\__store24($l3 + 3176, 0, $l4, $l2);
F569::run(($l3 + 3176) & 0xFFFFFFFF, $l4, $l4, 3707274973);
$l2 = (namespace\__loadI32($l3 + 3176));
$l4 = (namespace\__loadI64($l3 + 3184));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l3 + 3192)), $l4, $l2);
B201:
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
