<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2166 {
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
$l3 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI32($l0 + 4952)) < 560))) { goto B17; }
$l4 = (namespace\__loadI64($l0 + 2648));
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l6 = (namespace\__loadI32($l0 + 2640));
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B17; }
F906::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 3200, $l8);
$l9 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 3192, $l9);
namespace\__storeI32($l3 + 3188, (namespace\__loadI32($l3 + 12)));
$l10 = (namespace\__loadI32($l3 + 8));
namespace\__storeI32($l3 + 3184, $l10);
$t11 = namespace\__loadI328U($l7 + 27);
if (((((F1232::run(($l3 + 3184) & 0xFFFFFFFF, $t11)) & 1) === 0))) { goto B44; }
if ((($l8 < 1))) { goto B17; }
namespace\f64(($l3 + 3184) & 0xFFFFFFFF);
goto B17;
B44:
$l11 = 0;
$l12 = (int)(($l8 < -6917529027641081856));
$l9 = namespace\__add64((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l9), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B55; }
$l10 = ($l12) ? (($l3 + 3184) & 0xFFFFFFFF) : $l10;
$t16 = ($l9 & 0xFFFFFFFF);
if ($t16 === 0) { goto B62; } elseif ($t16 === 1) { goto B61; } else { goto B62; }
B62:
if (((namespace\f21($l10, 1054290, 2)))) { goto B55; }
if ((($l8 < 1))) { goto B17; }
namespace\f64(($l3 + 3184) & 0xFFFFFFFF);
goto B17;
B61:
$l11 = (int)(((namespace\f21($l10, 1054279, 3)) === 0));
B55:
if ((($l8 < 1))) { goto B77; }
namespace\f64(($l3 + 3184) & 0xFFFFFFFF);
B77:
if (($l11)) { goto B17; }
$l10 = 0;
$t23 = namespace\__loadI64($l0 + 2432);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B85; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B85:
$t27 = namespace\__loadI32($l0 + 728);
$t28 = namespace\__loadI64($l0 + 736);
F554::run(($l3 + 32) & 0xFFFFFFFF, $t27, $t28, $l10);
$l11 = (namespace\__loadI328U($l3 + 3091));
if ((($l11 < 19))) { goto B96; }
namespace\f888(($l3 + 32) & 0xFFFFFFFF);
goto B17;
B96:
if (((($l2 & 1) === 0))) { goto B104; }
$l8 = (namespace\__loadI64($l3 + 2648));
$t33 = namespace\__loadI64($l3 + 2640);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t33) === 0))) { goto B107; }
if (((namespace\__loadI328U($l0 + 5010)) & 1)) { goto B107; }
namespace\f888(($l3 + 32) & 0xFFFFFFFF);
goto B17;
B107:
namespace\__storeI328($l3 + 3143, 0);
namespace\__storeI328($l3 + 3092, 0);
B104:
$l12 = ($l0 + 472) & 0xFFFFFFFF;
$l2 = ($l7 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32($l2));
if ((($l2 === 4294967295))) { goto B124; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) === 1))) { goto B124; }
$l2 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B124:
if ((($l11 === 18))) { goto B142; }
if ((($l2 !== 4294967295))) { goto B145; }
if ((($l11 === 2))) { goto B141; }
B145:
namespace\__storeI328($l3 + 3091, 0);
B142:
if ((($l2 === 4294967295))) { goto B141; }
$t46 = namespace\__loadI32($l3 + 1360);
$t47 = namespace\__loadI64($l3 + 1368);
$t48 = namespace\__loadI64($l3 + 1376);
F965::run($t46, $t47, $t48);
namespace\__zero24($l3 + 1360);
if ((((namespace\__loadI328U($l3 + 368)) !== 1))) { goto B162; }
F1149::run(($l3 + 368) & 0xFFFFFFFF);
B162:
namespace\__storeI64($l3 + 1528, 0);
namespace\__storeI328($l3 + 368, 0);
namespace\__storeI64($l3 + 1536, 0);
namespace\__storeI328($l3 + 1544, 0);
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1632, 0);
namespace\__storeI328($l3 + 3103, 0);
namespace\__storeI328($l3 + 3096, 0);
namespace\__storeI3216($l3 + 3094, 0);
namespace\__storeI64($l3 + 2984, 0);
namespace\__storeI328($l3 + 1640, 4);
if (((((((namespace\__loadI328U($l3 + 32)) + 4294967291) & 0xFFFFFFFF) & 255) > 1))) { goto B179; }
F1140::run(($l3 + 32) & 0xFFFFFFFF);
B179:
namespace\__storeI32($l3 + 3064, 0);
namespace\__storeI328($l3 + 32, 0);
B141:
$l2 = (namespace\f69(($l0 + 4640) & 0xFFFFFFFF, 8, 3707274973));
namespace\__storeI32($l2 + 4, $l10);
namespace\__storeI32($l2, $l1);
$t54 = namespace\__loadI328U($l0 + 5006);
$t55 = namespace\__loadI328U($l0 + 5010);
namespace\__storeI328($l0 + 5006, ($t54 | $t55) & 1);
$l6 = (F134::run($l12, ($l3 + 32) & 0xFFFFFFFF));
$l4 = (namespace\__loadI64($l0 + 2432));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B203; }
namespace\__store24($l3 + 3208, 0, $l4, $l2);
namespace\f579(($l3 + 3208) & 0xFFFFFFFF, $l4, $l4, 3707274973);
$l2 = (namespace\__loadI32($l3 + 3208));
$l4 = (namespace\__loadI64($l3 + 3216));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l3 + 3224)), $l4, $l2);
B203:
namespace\__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
B17:
$__bloodpdfEngineG0 = ($l3 + 3232) & 0xFFFFFFFF;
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
