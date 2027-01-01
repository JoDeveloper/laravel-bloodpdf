<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1223 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__fill($__bloodpdfEngineM, ($l10 + 264) & 0xFFFFFFFF, 0, 112);
$t0 = namespace\__loadI64($l0 + 1624);
$l11 = $l2;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B14; }
$l12 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF)));
F873::run(($l10 + 8) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l2);
$l13 = (namespace\__loadI64($l10 + 24));
namespace\__storeI64($l10 + 392, $l13);
$l14 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 384, $l14);
namespace\__storeI32($l10 + 380, (namespace\__loadI32($l10 + 12)));
$l15 = (namespace\__loadI32($l10 + 8));
namespace\__storeI32($l10 + 376, $l15);
$l16 = (int)(($l13 < -6917529027641081856));
$l14 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $l14;
if ((($l14 !== 4))) { goto B34; }
if ((((namespace\__loadI32((($l16) ? (($l10 + 376) & 0xFFFFFFFF) : $l15))) !== 1752457581))) { goto B34; }
if ((($l13 < 1))) { goto B42; }
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B42:
F1224::run(($l10 + 264) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 264) & 0xFFFFFFFF, 104);
namespace\f113($l9, ($l10 + 160) & 0xFFFFFFFF);
goto B11;
B34:
if (((((F1225::run(($l10 + 376) & 0xFFFFFFFF, $l12)) & 1) === 0))) { goto B52; }
if ((($l13 < 1))) { goto B56; }
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B56:
F1226::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B52:
if ((($l14 !== 3))) { goto B65; }
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 376) & 0xFFFFFFFF) : $l15, 1056982, 3)))) { goto B65; }
if ((($l13 < 1))) { goto B71; }
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B71:
F1227::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B65:
$l12 = (F1228::run(($l10 + 376) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B82; }
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B82:
if (((($l12 & 1) === 0))) { goto B87; }
F1229::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B87:
$l12 = 0;
$t22 = namespace\__loadI64($l0 + 1424);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B95; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B95:
$l15 = (F1230::run($l0, $l12, $l3, $l4));
if ((($l15 === $l12))) { goto B103; }
$l13 = (namespace\__loadI64($l0 + 1424));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B13; }
$l12 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B114; }
namespace\__store24($l10 + 56, 0, $l13, $l12);
F527::run(($l10 + 56) & 0xFFFFFFFF, $l13, $l13, 3000869945);
$l12 = (namespace\__loadI32($l10 + 56));
$l13 = (namespace\__loadI64($l10 + 64));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l10 + 72)), $l13, $l12);
B114:
namespace\__storeI32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
B103:
$t36 = namespace\__loadI64($l0 + 264);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN)))) { goto B12; }
$l12 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF)));
if ((($l12 > 9))) { goto B138; }
$l15 = (1 << ($l12 & 31)) & 0xFFFFFFFF;
if (($l15 & 48)) { goto B145; }
if (($l15 & 192)) { goto B144; }
if ((((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 768) === 0))) { goto B138; }
$t44 = namespace\__loadI328U($l8);
$t45 = namespace\__loadF64($l8 + 8);
F1231::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t44, $t45);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B145:
$t46 = namespace\__loadI328U($l8);
$t47 = namespace\__loadF64($l8 + 8);
F1232::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t46, $t47);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B144:
$t48 = namespace\__loadI328U($l8);
$t49 = namespace\__loadF64($l8 + 8);
F1233::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t48, $t49);
namespace\f113($l9, ($l10 + 56) & 0xFFFFFFFF);
goto B11;
B138:
namespace\__zero24($l10 + 32);
F1234::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l10 + 32) & 0xFFFFFFFF, $l9);
goto B11;
B14:
namespace\f48(1500434972, 1);
namespace\__trap();
B13:
namespace\f48(1500434972, 102);
namespace\__trap();
B12:
namespace\f48(1500434972, 112);
namespace\__trap();
B11:
$__bloodpdfEngineG0 = ($l10 + 400) & 0xFFFFFFFF;
}
}
