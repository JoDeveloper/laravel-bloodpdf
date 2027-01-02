<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F219 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\f175(($l10 + 184) & 0xFFFFFFFF, $l1, 1234344);
$l1 = (namespace\__loadI328U($l10 + 184));
if ((($l1 !== 5))) { goto B15; }
namespace\f175(($l10 + 104) & 0xFFFFFFFF, ($l10 + 184) & 0xFFFFFFFF, 1247192);
$l1 = (namespace\__loadI328U($l10 + 104));
$t3 = namespace\__loadI328U($l10 + 112);
$l11 = ((int)(($l1 === 1))) & $t3;
if ((($l1 < 2))) { goto B25; }
namespace\f171(($l10 + 104) & 0xFFFFFFFF);
B25:
if ((($l11 === 0))) { goto B10; }
$l12 = (namespace\__loadI64($l2 + 16));
$t7 = namespace\__loadI64($l2 + 8);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t7) === 0))) { goto B10; }
namespace\f175(($l10 + 48) & 0xFFFFFFFF, ($l10 + 184) & 0xFFFFFFFF, 1234440);
$l11 = 0;
namespace\f182(($l10 + 24) & 0xFFFFFFFF, ($l10 + 48) & 0xFFFFFFFF, 1053886, 0, 6, 0);
$l12 = (namespace\__loadI64($l10 + 40));
$l13 = (namespace\__loadI64($l10 + 32));
$l14 = (namespace\__loadI32($l10 + 28));
$l1 = (namespace\__loadI32($l10 + 24));
if ((((namespace\__loadI328U($l10 + 48)) < 2))) { goto B48; }
namespace\f171(($l10 + 48) & 0xFFFFFFFF);
B48:
namespace\__storeI32($l10 + 164, $l14);
namespace\__storeI32($l10 + 160, $l1);
namespace\__storeI64($l10 + 176, $l12);
namespace\__storeI64($l10 + 168, $l13);
$l13 = namespace\__add64(((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l13), -3);
if ((((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B12; }
$t16 = ($l13 & 0xFFFFFFFF);
if ($t16 === 0) { goto B13; } elseif ($t16 === 1) { goto B12; } elseif ($t16 === 2) { goto B14; } else { goto B13; }
B15:
if ((($l1 < 2))) { goto B9; }
goto B10;
B14:
$l11 = (int)(((namespace\f21((($l12 < -6917529027641081856)) ? (($l10 + 160) & 0xFFFFFFFF) : $l1, 1050826, 5)) === 0));
goto B12;
B13:
if (((namespace\f21((($l12 < -6917529027641081856)) ? (($l10 + 160) & 0xFFFFFFFF) : $l1, 1059877, 3)))) { goto B12; }
if ((($l12 < 1))) { goto B11; }
namespace\f64(($l10 + 160) & 0xFFFFFFFF);
goto B11;
B12:
if ((($l12 < 1))) { goto B80; }
namespace\f64(($l10 + 160) & 0xFFFFFFFF);
B80:
$l7 = ($l11) ? $l6 : (($l6 + $l7) * (0.5));
B11:
F2290::run(($l10 + 8) & 0xFFFFFFFF, $l3, $l4, $l7, $l5);
$t23 = namespace\__loadF64($l10 + 8);
$t24 = namespace\__loadF64($l10 + 16);
$t25 = F211::run($l5);
$t26 = F212::run($l5);
F2292::run($l0, ($l10 + 184) & 0xFFFFFFFF, $l2, $t23, $t24, $t25, $t26, $l8, $l9);
B10:
namespace\f171(($l10 + 184) & 0xFFFFFFFF);
B9:
$__bloodpdfEngineG0 = ($l10 + 240) & 0xFFFFFFFF;
}
}
