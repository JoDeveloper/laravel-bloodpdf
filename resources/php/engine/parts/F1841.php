<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1841 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__zero24($l7 + 40);
namespace\__storeI64($l7 + 32, 0);
namespace\f65(($l7 + 8) & 0xFFFFFFFF, $l6);
$l8 = (namespace\__loadI64($l7 + 24));
namespace\__storeI64($l7 + 296, $l8);
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 288, $l9);
namespace\__storeI64($l7 + 280, (namespace\__loadI64($l7 + 8)));
if ((namespace\__ltu64((namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -8)), -3))) { goto B27; }
$l10 = 1;
$l11 = (F421::run(($l7 + 280) & 0xFFFFFFFF, 1241136));
$l12 = (F421::run(($l7 + 280) & 0xFFFFFFFF, 1235736));
if (((((F421::run(($l7 + 280) & 0xFFFFFFFF, 1235808)) & 1) === 0))) { goto B26; }
if ((($l8 < 1))) { goto B25; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
goto B25;
B27:
if ((($l8 < 1))) { goto B43; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
B43:
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l7 + 152, $l8);
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l6)));
if ((($l8 > 0))) { goto B56; }
if ((($l8 !== -5764607523034234880))) { goto B55; }
B56:
namespace\f115(($l7 + 136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 152));
B55:
$l9 = (namespace\__loadI64($l7 + 144));
$l6 = (namespace\__loadI32($l7 + 140));
$l4 = (namespace\__loadI32($l7 + 136));
goto B24;
B26:
$l10 = (F421::run(($l7 + 280) & 0xFFFFFFFF, 1235832));
if ((($l8 < 1))) { goto B76; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
B76:
if (((($l11 | $l12) | $l10) & 1)) { goto B25; }
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l7 + 128, $l8);
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l6)));
if ((($l8 > 0))) { goto B91; }
if ((($l8 !== -5764607523034234880))) { goto B90; }
B91:
namespace\f115(($l7 + 112) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 128));
B90:
$l9 = (namespace\__loadI64($l7 + 120));
$l6 = (namespace\__loadI32($l7 + 116));
$l4 = (namespace\__loadI32($l7 + 112));
goto B24;
B25:
F1038::run(($l7 + 192) & 0xFFFFFFFF, $l4, $l5);
$l6 = 0;
$l12 = (namespace\__loadI328U($l7 + 192));
$l13 = $l12 & 255;
$t32 = namespace\__loadI328U($l7 + 272);
$l14 = ((int)(($l13 !== 0))) & ($t32 ^ 1);
if ((($l11 | ($l10 & $l14)) & 1)) { goto B112; }
$l6 = (namespace\__loadI328U($l4 + 128));
if ((($l6 === 0))) { goto B111; }
$t36 = namespace\__loadI32($l4 + 136);
$l8 = (namespace\__loadI64($l4 + 144));
F1834::run(($l7 + 160) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $t36, $l8, $l5);
if ((((namespace\__loadI328U($l7 + 160)) === 0))) { goto B111; }
$l8 = (namespace\__loadI64($l7 + 184));
$l9 = (namespace\__loadI64($l7 + 176));
$l6 = (namespace\__loadI32($l7 + 172));
$l4 = (namespace\__loadI32($l7 + 168));
if (((($l12 & 255) === 0))) { goto B24; }
F2486::run(($l7 + 192) & 0xFFFFFFFF);
goto B24;
B112:
$l8 = 0;
$l9 = 19;
$l4 = 1061126;
if ((($l13 === 0))) { goto B24; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 273)) & 1) === 0))) { goto B150; }
$l8 = (namespace\__loadI64($l7 + 264));
namespace\__storeI64($l7 + 104, $l8);
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 88, (namespace\__loadI64($l7 + 248)));
if ((($l8 > 0))) { goto B162; }
if ((($l8 !== -5764607523034234880))) { goto B161; }
B162:
namespace\f115(($l7 + 88) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 104));
B161:
F1010::run($l5);
$l9 = (namespace\__loadI64($l7 + 96));
$l6 = (namespace\__loadI32($l7 + 92));
$l4 = (namespace\__loadI32($l7 + 88));
goto B24;
B150:
F1010::run($l5);
goto B24;
B111:
if (($l6 & $l14)) { goto B187; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B187; }
$l6 = (namespace\__loadI32((($l1 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 !== 4294967295))) { goto B186; }
B187:
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1061126;
if (((($l12 & 255) === 0))) { goto B24; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 273)) & 1) === 0))) { goto B185; }
$l8 = (namespace\__loadI64($l7 + 264));
namespace\__storeI64($l7 + 80, $l8);
namespace\__storeI64($l7 + 72, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 64, (namespace\__loadI64($l7 + 248)));
if ((($l8 > 0))) { goto B215; }
if ((($l8 !== -5764607523034234880))) { goto B214; }
B215:
namespace\f115(($l7 + 64) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 80));
B214:
F1010::run($l5);
$l9 = (namespace\__loadI64($l7 + 72));
$l6 = (namespace\__loadI32($l7 + 68));
$l4 = (namespace\__loadI32($l7 + 64));
goto B24;
B186:
if (((($l12 & 255) === 0))) { goto B234; }
F2486::run(($l7 + 192) & 0xFFFFFFFF);
B234:
F1835::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l5);
if (((namespace\__loadI328U($l7 + 32)))) { goto B184; }
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1061126;
goto B24;
B185:
F1010::run($l5);
goto B24;
B184:
$l8 = (namespace\__loadI64($l7 + 56));
$l9 = (namespace\__loadI64($l7 + 48));
$l6 = (namespace\__loadI32($l7 + 44));
$l4 = (namespace\__loadI32($l7 + 40));
B24:
namespace\__storeI32($l0, $l4);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
