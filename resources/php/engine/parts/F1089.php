<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1089 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1062::run(($l5 + 120) & 0xFFFFFFFF, $l1, 44);
$l6 = (namespace\__loadI64($l5 + 136));
$l1 = (namespace\__loadI32($l5 + 120));
$l7 = (namespace\__loadI64($l5 + 128));
if ((($l7 === 3))) { goto B21; }
namespace\f315($l1, $l7, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B21:
namespace\f968(($l5 + 96) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l5 + 112));
$l9 = (namespace\__loadI32($l5 + 96));
$l7 = (namespace\__loadI64($l5 + 104));
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B36; }
$l10 = (namespace\__loadI64($l9 + 16));
$t9 = namespace\__loadI64($l9 + 8);
$l11 = (int)(($l10 < -6917529027641081856));
if ((((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t9) !== 2))) { goto B36; }
$t11 = namespace\__loadI32($l9);
if ((((namespace\f21(($l11) ? $l9 : $t11, 1055155, 2)) === 0))) { goto B35; }
B36:
namespace\f315($l9, $l7, $l8);
namespace\f315($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B35:
namespace\__store24($l5 + 144, 0, 66, 1087761);
$l11 = (namespace\f63(($l5 + 144) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF));
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B61; }
namespace\f315($l9, $l7, $l8);
namespace\f315($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B61:
if ((($l7 === 2))) { goto B72; }
if ((($l7 !== 4))) { goto B76; }
if ((((int)((($l11 & 2147483646) !== 2))) & ((int)((($l11 & 2147483645) !== 5))))) { goto B76; }
$l10 = (namespace\__loadI64((($l9 + 88) & 0xFFFFFFFF)));
$t20 = namespace\__loadI64((($l9 + 80) & 0xFFFFFFFF));
$l12 = (int)(($l10 < -6917529027641081856));
if ((((($l12) ? (((($l10 >> 56) & 255)) & 31) : $t20) !== 3))) { goto B76; }
$l13 = ($l9 + 72) & 0xFFFFFFFF;
$t22 = namespace\__loadI32($l13);
if ((((namespace\f21(($l12) ? $l13 : $t22, 1058042, 3)) === 0))) { goto B75; }
B76:
namespace\f315($l9, $l7, $l8);
namespace\f315($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B75:
$l13 = (namespace\f63(1228880, ($l9 + 48) & 0xFFFFFFFF));
namespace\f315($l9, 4, $l8);
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > namespace\__s32(4294967295)))) { goto B71; }
namespace\f315($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B72:
namespace\f315($l9, 2, $l8);
$l13 = 0;
B71:
F2214::run(($l5 + 248) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
$l9 = (namespace\__loadI328U($l5 + 248));
$l12 = (($l5 + 248) & 0xFFFFFFFF) | 1;
namespace\__copy($__bloodpdfEngineM, ($l5 + 2) & 0xFFFFFFFF, $l12, 47);
if ((($l9 !== 1))) { goto B116; }
$l14 = (namespace\__loadF64($l5 + 296));
namespace\__copy($__bloodpdfEngineM, ($l5 + 208) & 0xFFFFFFFF, ((($l5 + 2) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, 40);
F2214::run(($l5 + 248) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2, $l3, $l4);
namespace\f315($l1, 3, $l6);
$l1 = (namespace\__loadI328U($l5 + 248));
namespace\__copy($__bloodpdfEngineM, ($l5 + 49) & 0xFFFFFFFF, $l12, 47);
if ((($l1 === 1))) { goto B115; }
namespace\__storeI328($l0, 0);
goto B20;
B116:
namespace\f315($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B115:
$l15 = (namespace\__loadF64($l5 + 296));
namespace\__copy($__bloodpdfEngineM, ($l5 + 168) & 0xFFFFFFFF, ((($l5 + 49) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, 40);
$l1 = (int)(($l15 < (0.0)));
$l16 = (($l14 < (0.0))) ? (($l1) ? (0.5) : ((1.0) - $l15)) : $l14;
$l15 = ($l1) ? ((1.0) - $l16) : $l15;
$l14 = $l16 + $l15;
if (((((int)(($l14 <= (0.0)))) === 0))) { goto B139; }
namespace\__storeI328($l0, 0);
goto B20;
B139:
F2013::run($l0, ($l5 + 208) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, namespace\__fdiv($l16, $l14), namespace\__fdiv($l15, $l14), (($l14 < (1.0))) ? $l14 : (1.0), $l11, $l13);
B20:
$__bloodpdfEngineG0 = ($l5 + 304) & 0xFFFFFFFF;
}
}
