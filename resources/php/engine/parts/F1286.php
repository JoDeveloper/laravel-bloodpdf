<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1286 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l6 < 32))) { goto B11; }
if (((F77::run($l6)) & 1)) { goto B11; }
if (((F1342::run($l0, $l1, $l6)) & 1)) { goto B11; }
$l8 = (namespace\__loadI32($l0 + 24));
$l9 = (namespace\__loadI64($l0 + 32));
$l10 = (int)(($l9 === 0));
if ((((namespace\__loadI328U($l0 + 104)) !== 1))) { goto B26; }
$l11 = 0;
if ((($l9 !== 0))) { goto B25; }
B26:
F1327::run(($l7 + 64) & 0xFFFFFFFF, $l6);
$l11 = (int)(((namespace\__loadI648U($l7 + 64)) !== 0));
B25:
$l8 = ($l10) ? 1299584 : $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B40; }
F1343::run(($l7 + 48) & 0xFFFFFFFF, $l2);
$l12 = (namespace\__loadI64($l7 + 56));
$l13 = (namespace\__loadI64($l7 + 48));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B46; }
$l0 = (F1344::run($l2, $l13, $l12));
$l13 = (F1345::run($l8, $l9, $l2, $l13, $l12, 0, $l4, $l5, $l6, 100.0));
$l12 = $l13 & 255;
$l0 = $l0 & 255;
if ((($l0 === 0))) { goto B58; }
if ((($l12 !== 1))) { goto B62; }
$l1 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B11;
B62:
$l12 = (F1345::run($l8, $l9, 1245920, 0, 0, $l0, $l4, $l5, $l6, 100.0));
if (((($l12 & 255) !== 1))) { goto B68; }
$l1 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B11;
B68:
if ((($l0 !== 2))) { goto B76; }
$l12 = (F1345::run($l8, $l9, 1245920, 0, 0, 3, $l4, $l5, $l6, 100.0));
if (((($l12 & 255) !== 1))) { goto B76; }
$l1 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B11;
B76:
if ((($l11 === 0))) { goto B46; }
F261::run(($l7 + 24) & 0xFFFFFFFF, $l2);
namespace\__storeI32($l7 + 84, 0);
$l3 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 96, $l3);
namespace\__storeI64($l7 + 88, (namespace\__loadI64($l7 + 32)));
namespace\__storeI32($l7 + 80, (namespace\__loadI32($l7 + 24)));
$l1 = (F1346::run(($l7 + 80) & 0xFFFFFFFF, $l4, $l5));
if ((($l3 < 1))) { goto B11; }
namespace\f64(($l7 + 80) & 0xFFFFFFFF);
goto B11;
B58:
if ((($l12 === 1))) { goto B39; }
if ((($l11 === 0))) { goto B46; }
F261::run($l7, $l2);
namespace\__storeI32($l7 + 108, 0);
$l12 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 120, $l12);
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l7 + 8)));
namespace\__storeI32($l7 + 104, (namespace\__loadI32($l7)));
if (((((namespace\f341(1220968, ($l7 + 104) & 0xFFFFFFFF)) & 1) === 0))) { goto B117; }
$l1 = (F1346::run(($l7 + 104) & 0xFFFFFFFF, $l4, $l5));
if ((($l12 < 1))) { goto B11; }
namespace\f64(($l7 + 104) & 0xFFFFFFFF);
goto B11;
B117:
if ((($l12 < 1))) { goto B46; }
namespace\f64(($l7 + 104) & 0xFFFFFFFF);
B46:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B40:
$l3 = (F1345::run($l8, $l9, 1245920, 0, 0, 0, $l4, $l5, $l6, 100.0));
if (((($l3 & 255) !== 1))) { goto B11; }
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B11;
B39:
$l1 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l7 + 128) & 0xFFFFFFFF;
return $l1;
}
}
