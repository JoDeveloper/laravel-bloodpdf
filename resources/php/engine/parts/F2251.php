<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2251 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadF64($l5 + 24));
$l9 = (namespace\__loadF64($l5 + 16));
if (((((int)(($l3 <= (0.0)))) | ((((int)(($l4 <= (0.0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 <= (0.0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 <= (0.0)))) << (2 & 31)) & 0xFFFFFFFF)))) { goto B13; }
namespace\f65(($l7 + 24) & 0xFFFFFFFF, $l6);
$l10 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 64, $l10);
namespace\__storeI64($l7 + 56, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7 + 48, (namespace\__loadI64($l7 + 24)));
F1910::run($l7, ($l7 + 48) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 16));
$l12 = (namespace\__loadI64($l7 + 8));
$l6 = (namespace\__loadI32($l7));
if ((($l10 < 1))) { goto B35; }
namespace\f64(($l7 + 48) & 0xFFFFFFFF);
B35:
namespace\__storeI32($l7 + 76, 0);
namespace\__storeI32($l7 + 72, $l6);
namespace\__storeI64($l7 + 88, $l11);
namespace\__storeI64($l7 + 80, $l12);
$l13 = (int)(($l11 < -6917529027641081856));
if ((((($l13) ? (((($l11 >> 56) & 255)) & 31) : $l12) !== 4))) { goto B12; }
if (((namespace\f21(($l13) ? (($l7 + 72) & 0xFFFFFFFF) : $l6, 1058549, 4)))) { goto B12; }
if ((($l11 < 1))) { goto B50; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
B50:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0 + 16, 0);
$l14 = namespace\__fdiv($l9, $l3);
namespace\__storeF64($l0, $l14);
$l3 = namespace\__fdiv($l8, $l4);
namespace\__storeF64($l0 + 24, $l3);
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l5)) - ($l1 * $l14));
namespace\__storeF64($l0 + 40, (namespace\__loadF64($l5 + 8)) - ($l2 * $l3));
goto B11;
B13:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 4607182418800017408);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 4607182418800017408);
namespace\__storeF64($l0 + 40, (namespace\__loadF64($l5 + 8)));
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l5)));
goto B11;
B12:
$l14 = namespace\__fdiv($l9, $l3);
$l15 = namespace\__fdiv($l8, $l4);
if (((((namespace\f325(($l7 + 72) & 0xFFFFFFFF, 1229472)) & 1) === 0))) { goto B82; }
if ((($l14 > $l15))) { goto B79; }
if ((($l15 != $l15))) { goto B79; }
if ((($l14 != $l15))) { goto B81; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B79;
B82:
if ((($l14 < $l15))) { goto B79; }
if ((($l15 != $l15))) { goto B79; }
if ((($l14 == $l15))) { goto B80; }
B81:
$l14 = $l15;
goto B79;
B80:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
B79:
$l15 = 0.0;
if (((namespace\f325(($l7 + 72) & 0xFFFFFFFF, 1229856)) & 1)) { goto B108; }
$l15 = ((namespace\f325(($l7 + 72) & 0xFFFFFFFF, 1229616)) & 1) ? (1.0) : (0.5);
B108:
if (((((namespace\f325(($l7 + 72) & 0xFFFFFFFF, 1229688)) & 1) === 0))) { goto B116; }
$l16 = 0.0;
if ((($l11 < 1))) { goto B115; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
goto B115;
B116:
$l6 = (namespace\f325(($l7 + 72) & 0xFFFFFFFF, 1229424));
if ((($l11 < 1))) { goto B128; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
B128:
$l16 = ($l6 & 1) ? (1.0) : (0.5);
B115:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeF64($l0, $l14);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 24, $l14);
$t34 = namespace\__loadF64($l5 + 8);
namespace\__storeF64($l0 + 40, ((($l8 - ($l4 * $l14)) * $l16) + $t34) - ($l2 * $l14));
$t35 = namespace\__loadF64($l5);
namespace\__storeF64($l0 + 32, ((($l9 - ($l3 * $l14)) * $l15) + $t35) - ($l1 * $l14));
B11:
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
}
}
