<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1381 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 120) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l2 + 232, $l3);
$l4 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 224, $l4);
namespace\__storeI32($l2 + 220, (namespace\__loadI32($l2 + 124)));
$l5 = (namespace\__loadI32($l2 + 120));
namespace\__storeI32($l2 + 216, $l5);
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l4 !== 0))) { goto B26; }
if ((($l3 < 1))) { goto B30; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B30:
namespace\__storeI64($l0 + 4, 0);
namespace\__storeI32($l0, 1098060);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 20, 0);
namespace\__storeI64($l0 + 28, 0);
namespace\__storeI32($l0 + 24, 1098060);
namespace\__storeI64($l0 + 36, 0);
namespace\__storeI32($l0 + 44, 0);
goto B25;
B26:
$l1 = ($l0 + 24) & 0xFFFFFFFF;
if (((((namespace\f66(($l2 + 216) & 0xFFFFFFFF, 1236392)) & 1) === 0))) { goto B46; }
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 224)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 216)));
namespace\__storeI64($l0 + 4, 0);
namespace\__storeI32($l0, 1098060);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 20, 0);
goto B25;
B46:
F887::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 208, $l6);
namespace\__storeI64($l2 + 200, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 192, (namespace\__loadI64($l2 + 96)));
if (((((namespace\f66(($l2 + 192) & 0xFFFFFFFF, 1227656)) & 1) === 0))) { goto B72; }
if ((($l6 < 1))) { goto B71; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
goto B71;
B72:
$l7 = (namespace\f66(($l2 + 192) & 0xFFFFFFFF, 1227896));
if ((($l6 < 1))) { goto B83; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
B83:
if (((($l7 & 1) === 0))) { goto B70; }
B71:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 224)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 216)));
namespace\__storeI64($l0 + 4, 0);
namespace\__storeI32($l0, 1098060);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 20, 0);
goto B25;
B70:
$l1 = (($l3 < -6917529027641081856)) ? (($l2 + 216) & 0xFFFFFFFF) : $l5;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l3))) { goto B108; }
$l3 = $l4;
goto B105;
B108:
$l5 = (namespace\__loadI328U($l1));
if ((((int)(($l5 < 33))) & (((namespace\__shru64(4294981120, $l5)) & 0xFFFFFFFF)))) { goto B105; }
if ((($l5 === 40))) { goto B105; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B105:
namespace\f67(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
$l6 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 184, $l6);
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l2 + 72)));
namespace\f65(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 64));
$l9 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI32($l2 + 52));
$l5 = (namespace\__loadI32($l2 + 48));
if ((($l6 < 1))) { goto B142; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B142:
namespace\f67(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l3, $l4);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 160, $l3);
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 24)));
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B155; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B155:
namespace\f65($l2, ($l2 + 144) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 16));
$l6 = (namespace\__loadI64($l2 + 8));
$l7 = (namespace\__loadI32($l2 + 4));
$l10 = (namespace\__loadI32($l2));
if ((($l3 < 1))) { goto B170; }
namespace\f64(($l2 + 144) & 0xFFFFFFFF);
B170:
namespace\__storeI64($l0 + 40, $l4);
namespace\__storeI64($l0 + 32, $l6);
namespace\__storeI32($l0 + 28, $l7);
namespace\__storeI32($l0 + 24, $l10);
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI32($l0, $l5);
B25:
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
