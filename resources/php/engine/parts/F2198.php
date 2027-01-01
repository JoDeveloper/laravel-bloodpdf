<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2198 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l3 <= (0.0)))) { goto B15; }
if ((($l4 <= (0.0)))) { goto B15; }
$l8 = (namespace\__loadF64($l5 + 16));
if ((($l8 <= (0.0)))) { goto B15; }
$l9 = (namespace\__loadF64($l5 + 24));
if ((($l9 <= (0.0)))) { goto B15; }
namespace\f65(($l7 + 24) & 0xFFFFFFFF, $l6);
$l10 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 64, $l10);
namespace\__storeI64($l7 + 56, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7 + 48, (namespace\__loadI64($l7 + 24)));
F1744::run($l7, ($l7 + 48) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 16));
$l12 = (namespace\__loadI64($l7 + 8));
$l6 = (namespace\__loadI32($l7));
if ((($l10 < 1))) { goto B43; }
namespace\f64(($l7 + 48) & 0xFFFFFFFF);
B43:
namespace\__storeI32($l7 + 76, 0);
namespace\__storeI32($l7 + 72, $l6);
namespace\__storeI64($l7 + 88, $l11);
namespace\__storeI64($l7 + 80, $l12);
$l13 = (int)(($l11 < -6917529027641081856));
if ((((($l13) ? (((($l11 >> 56) & 255)) & 31) : $l12) !== 4))) { goto B14; }
if ((((namespace\__loadI32((($l13) ? (($l7 + 72) & 0xFFFFFFFF) : $l6))) !== 1701736302))) { goto B14; }
if ((($l11 < 1))) { goto B58; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
B58:
$t17 = namespace\__loadF64($l5 + 8);
$l4 = namespace\__fdiv($l9, $l4);
$l14 = $t17 - ($l2 * $l4);
$t18 = namespace\__loadF64($l5);
$l15 = namespace\__fdiv($l8, $l3);
$l3 = $t18 - ($l1 * $l15);
goto B13;
B15:
$l14 = (namespace\__loadF64($l5 + 8));
$l3 = (namespace\__loadF64($l5));
$l15 = 1.0;
$l4 = 1.0;
goto B13;
B14:
$l14 = namespace\__fdiv($l9, $l4);
$l15 = namespace\__fdiv($l8, $l3);
if (((((namespace\f341(($l7 + 72) & 0xFFFFFFFF, 1231768)) & 1) === 0))) { goto B84; }
if ((($l15 > $l14))) { goto B81; }
if ((($l14 != $l14))) { goto B81; }
if ((($l15 != $l14))) { goto B83; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B81;
B84:
if ((($l15 < $l14))) { goto B81; }
if ((($l14 != $l14))) { goto B81; }
if ((($l15 == $l14))) { goto B82; }
B83:
$l15 = $l14;
goto B81;
B82:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
B81:
$l16 = 0.0;
if (((namespace\f341(($l7 + 72) & 0xFFFFFFFF, 1232152)) & 1)) { goto B110; }
$l16 = ((namespace\f341(($l7 + 72) & 0xFFFFFFFF, 1231912)) & 1) ? (1.0) : (0.5);
B110:
if (((((namespace\f341(($l7 + 72) & 0xFFFFFFFF, 1231984)) & 1) === 0))) { goto B118; }
$l14 = 0.0;
if ((($l11 < 1))) { goto B117; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
goto B117;
B118:
$l6 = (namespace\f341(($l7 + 72) & 0xFFFFFFFF, 1231720));
if ((($l11 < 1))) { goto B130; }
namespace\f64(($l7 + 72) & 0xFFFFFFFF);
B130:
$l14 = ($l6 & 1) ? (1.0) : (0.5);
B117:
$t37 = namespace\__loadF64($l5 + 8);
$l14 = ((($l9 - ($l4 * $l15)) * $l14) + $t37) - ($l2 * $l15);
$t38 = namespace\__loadF64($l5);
$l3 = ((($l8 - ($l3 * $l15)) * $l16) + $t38) - ($l1 * $l15);
$l4 = $l15;
B13:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeF64($l0, $l15);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 40, $l14);
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l4);
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
}
}
