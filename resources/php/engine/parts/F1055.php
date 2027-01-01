<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1055 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1028::run(($l5 + 32) & 0xFFFFFFFF, $l1, 44);
$l6 = (namespace\__loadI64($l5 + 48));
$l1 = (namespace\__loadI32($l5 + 32));
$l7 = (namespace\__loadI64($l5 + 40));
if ((($l7 === 3))) { goto B21; }
namespace\f325($l1, $l7, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B21:
namespace\f934(($l5 + 8) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l5 + 24));
$l9 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64($l5 + 16));
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B36; }
$l10 = (namespace\__loadI64($l9 + 16));
$t9 = namespace\__loadI64($l9 + 8);
$l11 = (int)(($l10 < -6917529027641081856));
if ((((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t9) !== 2))) { goto B36; }
$t11 = namespace\__loadI32($l9);
if ((((namespace\__loadI3216U((($l11) ? $l9 : $t11))) === 28265))) { goto B35; }
B36:
namespace\f325($l9, $l7, $l8);
namespace\f325($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B35:
namespace\__store24($l5 + 56, 0, 66, 1087531);
$l11 = (namespace\f63(($l5 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF));
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B61; }
namespace\f325($l9, $l7, $l8);
namespace\f325($l1, 3, $l6);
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
if ((((namespace\f21(($l12) ? $l13 : $t22, 1057880, 3)) === 0))) { goto B75; }
B76:
namespace\f325($l9, $l7, $l8);
namespace\f325($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B75:
$l12 = (namespace\f63(1231328, ($l9 + 48) & 0xFFFFFFFF));
namespace\f325($l9, 4, $l8);
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > namespace\__s32(4294967295)))) { goto B71; }
namespace\f325($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B72:
namespace\f325($l9, 2, $l8);
$l12 = 0;
B71:
F2172::run(($l5 + 136) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
if ((((namespace\__loadI328U($l5 + 136)) !== 1))) { goto B112; }
$l14 = (namespace\__loadF64($l5 + 184));
F2172::run(($l5 + 80) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2, $l3, $l4);
namespace\f325($l1, 3, $l6);
if ((((namespace\__loadI328U($l5 + 80)) === 1))) { goto B111; }
namespace\__storeI328($l0, 0);
goto B20;
B112:
namespace\f325($l1, 3, $l6);
namespace\__storeI328($l0, 0);
goto B20;
B111:
$l15 = (namespace\__loadF64($l5 + 128));
$l1 = (int)(($l15 < (0.0)));
$l16 = (($l14 < (0.0))) ? (($l1) ? (0.5) : ((1.0) - $l15)) : $l14;
$l15 = ($l1) ? ((1.0) - $l16) : $l15;
$l14 = $l16 + $l15;
if (((((int)(($l14 <= (0.0)))) === 0))) { goto B130; }
namespace\__storeI328($l0, 0);
goto B20;
B130:
F1995::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, namespace\__fdiv($l16, $l14), namespace\__fdiv($l15, $l14), (($l14 < (1.0))) ? $l14 : (1.0), $l11, $l12);
B20:
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
