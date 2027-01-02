<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2495 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 3184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l6 = namespace\__add64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1), -6);
if ((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B6; }
$t3 = ($l6 & 0xFFFFFFFF);
if ($t3 === 0) { goto B13; } elseif ($t3 === 1) { goto B14; } else { goto B13; }
B14:
$t4 = namespace\__loadI32($l3);
$l3 = (($l5 < -6917529027641081856)) ? $l3 : $t4;
if ((((namespace\f21($l3, 1056150, 7)) === 0))) { goto B18; }
if (((namespace\f21($l3, 1051403, 7)))) { goto B6; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, $l1, 3152);
F130::run(($l4 + 32) & 0xFFFFFFFF);
goto B4;
B18:
F864::run(($l4 + 32) & 0xFFFFFFFF);
goto B4;
B13:
$t9 = namespace\__loadI32($l3);
if ((((namespace\f21((($l5 < -6917529027641081856)) ? $l3 : $t9, 1050772, 6)) === 0))) { goto B5; }
B6:
F1022::run(($l4 + 32) & 0xFFFFFFFF, $l1);
goto B4;
B5:
if ((((namespace\__loadI328U($l2)) === 0))) { goto B42; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 3152);
F130::run(($l4 + 32) & 0xFFFFFFFF);
goto B4;
B42:
F1022::run(($l4 + 32) & 0xFFFFFFFF, $l1);
B4:
namespace\__storeF64($l0 + 2832, (namespace\__loadF64($l4 + 2864)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l4 + 2008)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l4 + 2016)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l4 + 2024)));
F1034::run(($l4 + 8) & 0xFFFFFFFF);
$t18 = namespace\__loadI32($l0 + 1976);
$t19 = namespace\__loadI64($l0 + 1984);
$t20 = namespace\__loadI64($l0 + 1992);
namespace\f315($t18, $t19, $t20);
namespace\__storeI64($l0 + 1992, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 1984, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1976, (namespace\__loadI64($l4 + 8)));
namespace\__storeI32($l0 + 3052, (namespace\__loadI32($l4 + 3084)));
namespace\__storeF64($l0 + 2840, (namespace\__loadF64($l4 + 2872)));
namespace\__storeI328($l0 + 3074, (namespace\__loadI328U($l4 + 3106)));
$l3 = (namespace\__loadI328U($l4 + 3107));
namespace\f888(($l4 + 32) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3075, $l3);
$__bloodpdfEngineG0 = ($l4 + 3184) & 0xFFFFFFFF;
}
}
