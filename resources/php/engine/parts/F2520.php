<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2520 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\f183(($l10 + 320) & 0xFFFFFFFF, $l1, 1246952);
$l11 = (namespace\__loadI328U($l10 + 320));
$t1 = namespace\__loadI328U($l10 + 328);
$l12 = ((int)(($l11 === 1))) & $t1;
if ((($l11 < 2))) { goto B17; }
namespace\f179(($l10 + 320) & 0xFFFFFFFF);
B17:
if ((($l12 === 0))) { goto B22; }
namespace\f183(($l10 + 264) & 0xFFFFFFFF, $l1, 1247024);
F209::run(($l10 + 48) & 0xFFFFFFFF, $l5);
$l13 = (namespace\__loadI64($l10 + 64));
namespace\__storeI64($l10 + 256, $l13);
namespace\__storeI64($l10 + 248, (namespace\__loadI64($l10 + 56)));
namespace\__storeI64($l10 + 240, (namespace\__loadI64($l10 + 48)));
F224::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 264) & 0xFFFFFFFF, $l3, $l4, ($l10 + 240) & 0xFFFFFFFF, 1245680);
$l14 = (namespace\__loadI64($l10 + 40));
namespace\__storeI64($l10 + 440, $l14);
namespace\__storeI64($l10 + 432, (namespace\__loadI64($l10 + 32)));
namespace\__storeI64($l10 + 424, (namespace\__loadI64($l10 + 24)));
if ((((namespace\__loadI328U($l10 + 264)) < 2))) { goto B42; }
namespace\f179(($l10 + 264) & 0xFFFFFFFF);
B42:
if ((($l13 < 1))) { goto B48; }
namespace\f64(($l10 + 240) & 0xFFFFFFFF);
B48:
namespace\f183(($l10 + 184) & 0xFFFFFFFF, $l1, 1246544);
$l15 = (namespace\f196(($l10 + 184) & 0xFFFFFFFF, 12.0));
if ((((namespace\__loadI328U($l10 + 184)) < 2))) { goto B56; }
namespace\f179(($l10 + 184) & 0xFFFFFFFF);
B56:
namespace\f183(($l10 + 128) & 0xFFFFFFFF, $l1, 1247648);
$l16 = (namespace\f196(($l10 + 128) & 0xFFFFFFFF, 5.0));
if ((((namespace\__loadI328U($l10 + 128)) < 2))) { goto B65; }
namespace\f179(($l10 + 128) & 0xFFFFFFFF);
B65:
namespace\f183(($l10 + 72) & 0xFFFFFFFF, $l1, 1246232);
$l12 = 0;
namespace\f190($l10, ($l10 + 72) & 0xFFFFFFFF, 1054413, 0, 3, 0);
$l13 = (namespace\__loadI64($l10 + 16));
$l17 = (namespace\__loadI64($l10 + 8));
$l4 = (namespace\__loadI32($l10 + 4));
$l11 = (namespace\__loadI32($l10));
if ((((namespace\__loadI328U($l10 + 72)) < 2))) { goto B82; }
namespace\f179(($l10 + 72) & 0xFFFFFFFF);
B82:
namespace\__storeI32($l10 + 404, $l4);
namespace\__storeI32($l10 + 400, $l11);
namespace\__store24($l10 + 376, 0, 6, 1058842);
namespace\__storeI64($l10 + 416, $l13);
namespace\__storeI64($l10 + 408, $l17);
$l18 = $l7 + ($l9 * (0.5));
$l5 = $l6 + ($l8 * (0.5));
$l17 = namespace\__add64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l17), -3);
if ((((9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B98; }
$t26 = ($l17 & 0xFFFFFFFF);
if ($t26 === 0) { goto B109; } elseif ($t26 === 1) { goto B105; } elseif ($t26 === 2) { goto B104; } elseif ($t26 === 3) { goto B108; } elseif ($t26 === 4) { goto B98; } elseif ($t26 === 5) { goto B98; } elseif ($t26 === 6) { goto B106; } elseif ($t26 === 7) { goto B103; } elseif ($t26 === 8) { goto B102; } elseif ($t26 === 9) { goto B107; } else { goto B109; }
B109:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1054413, 3)))) { goto B98; }
$l18 = ($l7 - $l16) + ($l15 * (-0.5));
goto B98;
B108:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1055378, 6)))) { goto B98; }
$l18 = ($l15 * (0.5)) + (($l7 + $l9) + $l16);
goto B98;
B107:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1055385, 12)))) { goto B98; }
$l18 = (($l7 + $l9) - $l16) + ($l15 * (-0.5));
goto B98;
B106:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1054417, 9)))) { goto B98; }
$l18 = ($l15 * (0.5)) + ($l7 + $l16);
goto B98;
B105:
if ((((namespace\__loadI32(((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11))) !== 1952867692))) { goto B98; }
namespace\__storeI64($l10 + 384, 3);
namespace\__storeI32($l10 + 376, 1059698);
$l5 = $l6 - $l16;
goto B98;
B104:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051772, 5)))) { goto B98; }
namespace\__storeI64($l10 + 384, 5);
namespace\__storeI32($l10 + 376, 1050812);
$l5 = ($l6 + $l8) + $l16;
goto B98;
B103:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051946, 10)))) { goto B98; }
namespace\__storeI64($l10 + 384, 5);
namespace\__storeI32($l10 + 376, 1050812);
$l5 = $l6 + $l16;
goto B98;
B102:
$l12 = (int)(((namespace\f21((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051887, 11)) === 0));
B98:
if ((($l13 < 1))) { goto B164; }
namespace\f64(($l10 + 400) & 0xFFFFFFFF);
B164:
if ((($l12 === 0))) { goto B169; }
namespace\__store24($l10 + 376, 0, 3, 1059698);
$l5 = ($l6 + $l8) - $l16;
B169:
F205::run($l0, ($l10 + 424) & 0xFFFFFFFF, $l5, $l18, ($l10 + 376) & 0xFFFFFFFF, $l1, $l2, $l15, 1247936);
if ((($l14 < 1))) { goto B22; }
namespace\f64(($l10 + 424) & 0xFFFFFFFF);
B22:
$__bloodpdfEngineG0 = ($l10 + 448) & 0xFFFFFFFF;
}
}
