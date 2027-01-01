<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1826 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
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
if ((namespace\__ltu64((namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -8)), -3))) { goto B26; }
$l10 = 1;
$l11 = (F440::run(($l7 + 280) & 0xFFFFFFFF, 1240920));
$l12 = (F440::run(($l7 + 280) & 0xFFFFFFFF, 1236200));
if (((((F440::run(($l7 + 280) & 0xFFFFFFFF, 1236272)) & 1) === 0))) { goto B25; }
if ((($l8 < 1))) { goto B24; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
goto B24;
B26:
if ((($l8 < 1))) { goto B42; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
B42:
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l7 + 152, $l8);
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l6)));
if ((($l8 > 0))) { goto B55; }
if ((($l8 !== -5764607523034234880))) { goto B54; }
B55:
namespace\f73(($l7 + 136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 152));
B54:
$l9 = (namespace\__loadI64($l7 + 144));
$l6 = (namespace\__loadI32($l7 + 140));
$l4 = (namespace\__loadI32($l7 + 136));
goto B23;
B25:
$l10 = (F440::run(($l7 + 280) & 0xFFFFFFFF, 1236296));
if ((($l8 < 1))) { goto B75; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
B75:
if (((($l11 | $l12) | $l10) & 1)) { goto B24; }
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l7 + 128, $l8);
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l6)));
if ((($l8 > 0))) { goto B90; }
if ((($l8 !== -5764607523034234880))) { goto B89; }
B90:
namespace\f73(($l7 + 112) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 128));
B89:
$l9 = (namespace\__loadI64($l7 + 120));
$l6 = (namespace\__loadI32($l7 + 116));
$l4 = (namespace\__loadI32($l7 + 112));
goto B23;
B24:
F1001::run(($l7 + 192) & 0xFFFFFFFF, $l4, $l5);
$l6 = 0;
$l12 = (namespace\__loadI328U($l7 + 192));
$t32 = namespace\__loadI328U($l7 + 272);
$l13 = ((int)(($l12 !== 0))) & ($t32 ^ 1);
if ((($l11 | ($l10 & $l13)) & 1)) { goto B111; }
$l6 = (namespace\__loadI328U($l4 + 128));
if ((($l6 === 0))) { goto B110; }
$t36 = namespace\__loadI32($l4 + 136);
$l8 = (namespace\__loadI64($l4 + 144));
F1820::run(($l7 + 160) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $t36, $l8, $l5);
if ((((namespace\__loadI328U($l7 + 160)) === 0))) { goto B110; }
$l8 = (namespace\__loadI64($l7 + 184));
$l9 = (namespace\__loadI64($l7 + 176));
$l6 = (namespace\__loadI32($l7 + 172));
$l4 = (namespace\__loadI32($l7 + 168));
if (((($l12 & 255) === 0))) { goto B23; }
F2400::run(($l7 + 192) & 0xFFFFFFFF);
goto B23;
B111:
$l8 = 0;
$l9 = 19;
$l4 = 1060924;
if (((($l12 & 255) === 0))) { goto B23; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 273)) & 1) === 0))) { goto B148; }
$l8 = (namespace\__loadI64($l7 + 264));
namespace\__storeI64($l7 + 104, $l8);
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 88, (namespace\__loadI64($l7 + 248)));
if ((($l8 > 0))) { goto B160; }
if ((($l8 !== -5764607523034234880))) { goto B159; }
B160:
namespace\f73(($l7 + 88) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 104));
B159:
F973::run($l5);
$l9 = (namespace\__loadI64($l7 + 96));
$l6 = (namespace\__loadI32($l7 + 92));
$l4 = (namespace\__loadI32($l7 + 88));
goto B23;
B148:
F973::run($l5);
goto B23;
B110:
if (($l6 & $l13)) { goto B185; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B185; }
$l6 = (namespace\__loadI32((($l1 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 !== 4294967295))) { goto B184; }
B185:
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060924;
if (((($l12 & 255) === 0))) { goto B23; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 273)) & 1) === 0))) { goto B183; }
$l8 = (namespace\__loadI64($l7 + 264));
namespace\__storeI64($l7 + 80, $l8);
namespace\__storeI64($l7 + 72, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 64, (namespace\__loadI64($l7 + 248)));
if ((($l8 > 0))) { goto B213; }
if ((($l8 !== -5764607523034234880))) { goto B212; }
B213:
namespace\f73(($l7 + 64) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 80));
B212:
F973::run($l5);
$l9 = (namespace\__loadI64($l7 + 72));
$l6 = (namespace\__loadI32($l7 + 68));
$l4 = (namespace\__loadI32($l7 + 64));
goto B23;
B184:
if (((($l12 & 255) === 0))) { goto B232; }
F2400::run(($l7 + 192) & 0xFFFFFFFF);
B232:
F1821::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l5);
if (((namespace\__loadI328U($l7 + 32)))) { goto B182; }
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060924;
goto B23;
B183:
F973::run($l5);
goto B23;
B182:
$l8 = (namespace\__loadI64($l7 + 56));
$l9 = (namespace\__loadI64($l7 + 48));
$l6 = (namespace\__loadI32($l7 + 44));
$l4 = (namespace\__loadI32($l7 + 40));
B23:
namespace\__storeI32($l0, $l4);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
