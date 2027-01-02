<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1113 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1062::run(($l5 + 56) & 0xFFFFFFFF, $l1, 44);
$l6 = (namespace\__loadI32($l5 + 56));
$l7 = (namespace\__loadI64($l5 + 64));
if (((((int)(($l7 === 0))) === 0))) { goto B17; }
$t3 = namespace\__loadI64($l5 + 72);
namespace\f315($l6, 0, $t3);
$l1 = 0;
goto B16;
B17:
$l8 = 0;
$l9 = (namespace\__loadI64($l5 + 72));
$l10 = $l3 & 1;
$l11 = $l7;
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B38; }
namespace\f65(($l5 + 8) & 0xFFFFFFFF, $l1);
$l12 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 48, $l12);
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l5 + 8)));
if ((($l10 === 0))) { goto B37; }
$l13 = (F1926::run(($l5 + 32) & 0xFFFFFFFF)) & 255;
if ((($l12 < 1))) { goto B53; }
namespace\f64(($l5 + 32) & 0xFFFFFFFF);
B53:
$l13 = (int)(($l13 !== 4));
goto B36;
B38:
namespace\f315($l6, $l7, $l9);
$l1 = 0;
if (($l8 & 1)) { goto B33; }
goto B16;
B37:
$l13 = (F1102::run(($l5 + 32) & 0xFFFFFFFF)) & 255;
if ((($l12 < 1))) { goto B69; }
namespace\f64(($l5 + 32) & 0xFFFFFFFF);
B69:
$l13 = (int)(($l13 !== 3));
B36:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l8 = $l13 | $l8;
continue 1;
}
B33:
F1147::run($l0, ($l3 & 1) ? 4294967294 : 158, $l2, $l4);
$l1 = 1;
B16:
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return $l1;
}
}
