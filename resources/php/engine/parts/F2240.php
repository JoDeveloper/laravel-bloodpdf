<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2240 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\f183(($l9 + 136) & 0xFFFFFFFF, $l1, 1234344);
namespace\f190($l9, ($l9 + 136) & 0xFFFFFFFF, 1053769, 0, 6, 0);
$l10 = (namespace\__loadI64($l9 + 16));
$l11 = (namespace\__loadI64($l9 + 8));
$l12 = (namespace\__loadI32($l9 + 4));
$l13 = (namespace\__loadI32($l9));
if ((((namespace\__loadI328U($l9 + 136)) < 2))) { goto B22; }
namespace\f179(($l9 + 136) & 0xFFFFFFFF);
B22:
namespace\__storeI64($l9 + 232, $l10);
namespace\__storeI64($l9 + 224, $l11);
namespace\__storeI32($l9 + 220, $l12);
namespace\__storeI32($l9 + 216, $l13);
namespace\f183(($l9 + 80) & 0xFFFFFFFF, $l1, 1234080);
$l14 = (namespace\f196(($l9 + 80) & 0xFFFFFFFF, 4.0));
if ((((namespace\__loadI328U($l9 + 80)) < 2))) { goto B35; }
namespace\f179(($l9 + 80) & 0xFFFFFFFF);
B35:
namespace\f183(($l9 + 24) & 0xFFFFFFFF, $l1, 1246224);
$l15 = (namespace\f196(($l9 + 24) & 0xFFFFFFFF, 11.0));
if ((((namespace\__loadI328U($l9 + 24)) < 2))) { goto B44; }
namespace\f179(($l9 + 24) & 0xFFFFFFFF);
B44:
$l16 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l16 + -3) ? $v64 : namespace\__add64($l16, -3));
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B54; }
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { goto B62; } elseif ($t13 === 1) { goto B60; } elseif ($t13 === 2) { goto B61; } else { goto B62; }
B62:
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$l17 = ((namespace\f21($l13, 1059538, 3))) ? (0.0) : (1.0);
$l5 = $l5 * $l17;
if ((((namespace\f21($l13, 1054371, 3)) === 0))) { goto B53; }
goto B52;
B61:
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$l17 = ((namespace\f21($l13, 1050812, 5))) ? (0.0) : (-1.0);
if (((namespace\f21($l13, 1051856, 5)))) { goto B59; }
$l13 = 0;
$l5 = 1.0;
goto B51;
B60:
$l17 = 0.0;
if ((((namespace\__loadI32(((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13))) !== 1952867692))) { goto B59; }
$l13 = 0;
$l5 = -1.0;
goto B51;
B59:
$l5 = $l5 * $l17;
goto B52;
B54:
$l17 = 0.0;
$l5 = $l5 * (0.0);
if ((($l16 !== 6))) { goto B52; }
$l13 = (int)(((namespace\f21((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13, 1055336, 6)) === 0));
goto B51;
B53:
$l17 = -1.0;
if ((($l10 < 1))) { goto B50; }
namespace\f64(($l9 + 216) & 0xFFFFFFFF);
goto B50;
B52:
$l13 = 0;
B51:
if ((($l10 < 1))) { goto B112; }
namespace\f64(($l9 + 216) & 0xFFFFFFFF);
B112:
$l17 = ($l13) ? (1.0) : ($l6 * $l17);
B50:
namespace\__storeI64($l9 + 208, 0);
namespace\__storeI32($l9 + 196, 0);
$l13 = (int)(($l5 > (0.25)));
$l12 = (int)(($l5 < (-0.25)));
namespace\__storeI64($l9 + 200, ($l12) ? 3 : (($l13) ? 5 : 6));
namespace\__storeI32($l9 + 192, ($l12) ? 1059538 : (($l13) ? 1050812 : 1058718));
F205::run($l0, $l2, $l3 + ($l14 * $l5), $l4 + (($l14 + ($l15 * (0.5))) * $l17), ($l9 + 192) & 0xFFFFFFFF, $l1, $l7, $l15, $l8);
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
}
}
