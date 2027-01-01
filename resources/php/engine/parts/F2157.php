<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2157 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((!((23 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
F2607::run($l0, $l1, $l2, $l3, $l4);
goto B8;
B9:
$l6 = (namespace\__loadI64($l0 + 16));
$l7 = (namespace\__loadI64($l0 + 8));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 0))) { goto B20; }
namespace\__storeI64($l5 + 136, $l3);
namespace\__storeI64($l5 + 128, $l2);
namespace\__storeI64($l5 + 120, $l1);
F701::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, $l4, 1829779277);
$l4 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 48, $l4);
$l1 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 40, $l1);
$l8 = (namespace\__loadI32($l5 + 12));
namespace\__storeI32($l5 + 36, $l8);
$l9 = (namespace\__loadI32($l5 + 8));
namespace\__storeI32($l5 + 32, $l9);
if ((((int)(($l6 !== (PHP_INT_MIN)))) & ((int)((($l6 | $l7) !== 0))))) { goto B19; }
if ((!namespace\__ltu64($l4, -6917529027641081856))) { goto B19; }
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI32($l0 + 4, $l8);
namespace\__storeI32($l0, $l9);
goto B8;
B20:
$l6 = 16;
if ((((16 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B18; }
namespace\__storeI64($l5 + 112, -8070450532247928832);
namespace\__storeI64($l5 + 104, $l2);
namespace\__storeI6432($l5 + 96, $l1);
namespace\__storeI6432($l5 + 100, (($l1 >> 32) & 4294967295));
if ((($l4 === 16))) { goto B17; }
$l6 = $l4;
$t12 = namespace\__loadI328S((((($l5 + 96) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) > namespace\__s32(4294967231)))) { goto B17; }
namespace\f52(914889638, 69);
namespace\__trap();
B19:
$l8 = (int)(($l4 < -6917529027641081856));
F534::run($l0, ($l8) ? (($l5 + 32) & 0xFFFFFFFF) : $l9, ($l8) ? (((($l4 >> 56) & 255)) & 31) : $l1, 1829779277);
if ((($l4 < 1))) { goto B8; }
if ((((namespace\__loadI64($l5 + 48)) < 1))) { goto B8; }
namespace\f64(($l5 + 32) & 0xFFFFFFFF);
goto B8;
B18:
namespace\__storeI64($l5 + 88, $l3);
namespace\__storeI64($l5 + 80, $l2);
namespace\__storeI64($l5 + 64, $l2);
namespace\__storeI6432($l5 + 56, $l1);
namespace\__storeI6432($l5 + 60, (($l1 >> 32) & 4294967295));
namespace\__storeI64($l5 + 72, ((((namespace\__loadI64($l5 + 87)) >> 8) & 72057594037927935)) | -7566047373982433280);
$l6 = 23;
if ((($l4 !== 23))) { goto B16; }
goto B15;
B17:
F534::run($l0, ($l5 + 96) & 0xFFFFFFFF, $l6, 1829779277);
if ((((namespace\__loadI64($l5 + 112)) < 1))) { goto B8; }
namespace\f64(($l5 + 96) & 0xFFFFFFFF);
goto B8;
B16:
$l6 = $l4;
$t21 = namespace\__loadI328S((((($l5 + 56) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) > namespace\__s32(4294967231)))) { goto B15; }
namespace\f52(914889638, 99);
namespace\__trap();
B15:
F534::run($l0, ($l5 + 56) & 0xFFFFFFFF, $l6, 1829779277);
if ((((namespace\__loadI64($l5 + 72)) < 1))) { goto B8; }
namespace\f64(($l5 + 56) & 0xFFFFFFFF);
B8:
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
}
}
