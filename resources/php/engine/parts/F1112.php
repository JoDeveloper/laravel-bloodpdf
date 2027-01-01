<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1112 {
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
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 80) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l2 + 304, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 296, (namespace\__loadI64($l2 + 80)));
F884::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 288, $l3);
$l4 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 280, $l4);
namespace\__storeI32($l2 + 276, (namespace\__loadI32($l2 + 60)));
$l5 = (namespace\__loadI32($l2 + 56));
namespace\__storeI32($l2 + 272, $l5);
$l1 = 0;
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((((4 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B36; }
$t8 = ($l4 & 0xFFFFFFFF);
if ($t8 === 0) { goto B41; } elseif ($t8 === 1) { goto B36; } elseif ($t8 === 2) { goto B36; } elseif ($t8 === 3) { goto B36; } elseif ($t8 === 4) { goto B40; } else { goto B41; }
B41:
if ((($l3 < 1))) { goto B35; }
namespace\f64(($l2 + 272) & 0xFFFFFFFF);
goto B35;
B40:
$l1 = (int)(((namespace\__loadI32(((($l3 < -6917529027641081856)) ? (($l2 + 272) & 0xFFFFFFFF) : $l5))) === 1869903201));
B36:
if ((($l3 < 1))) { goto B53; }
namespace\f64(($l2 + 272) & 0xFFFFFFFF);
B53:
if ((($l1 === 0))) { goto B34; }
B35:
if ((((namespace\__loadI64($l2 + 312)) < 1))) { goto B61; }
namespace\f64(($l2 + 296) & 0xFFFFFFFF);
B61:
namespace\__storeI32($l0 + 36, 0);
namespace\__storeI32($l0 + 8, 1097744);
namespace\__storeI32($l0, 0);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI64($l0 + 25, 0);
goto B33;
B34:
namespace\f931(($l2 + 248) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 312)) < 1))) { goto B76; }
namespace\f64(($l2 + 296) & 0xFFFFFFFF);
B76:
$l5 = (namespace\__loadI32($l2 + 248));
$l6 = (namespace\__loadI64($l2 + 256));
if ((($l6 !== 0))) { goto B84; }
$t20 = namespace\__loadI64($l2 + 264);
namespace\f346($l5, 0, $t20);
namespace\__storeI32($l0 + 36, 0);
namespace\__storeI32($l0 + 8, 1097744);
namespace\__storeI32($l0, 0);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI64($l0 + 25, 0);
goto B33;
B84:
F884::run(($l2 + 32) & 0xFFFFFFFF, $l5);
$l3 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 240, $l3);
$l4 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 232, $l4);
namespace\__storeI32($l2 + 228, (namespace\__loadI32($l2 + 36)));
$l7 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 224, $l7);
$l1 = 0;
$l8 = (int)(($l3 < -6917529027641081856));
if ((((($l8) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4))) { goto B112; }
$l1 = (int)(((namespace\__loadI32((($l8) ? (($l2 + 224) & 0xFFFFFFFF) : $l7))) === 1851879539));
B112:
if ((($l3 < 1))) { goto B119; }
namespace\f64(($l2 + 224) & 0xFFFFFFFF);
B119:
$l7 = ($l0 + 8) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B125; }
namespace\__storeI64($l2 + 204, 0);
namespace\__storeI32($l2 + 200, 1097744);
namespace\__storeI64($l2 + 212, 0);
namespace\__storeI32($l2 + 220, 0);
$l8 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l3))) { goto B140; }
$l4 = (F1029::run($l1));
if (((($l4 & 255) !== 1))) { goto B139; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = ((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(0))) ? $l1 : $l8;
continue 2;
B140:
$t32 = namespace\__loadI64($l2 + 264);
namespace\f346($l5, $l6, $t32);
namespace\__storeI32($l0, 0);
namespace\__storeI32($l0 + 36, $l8);
namespace\__storeI328($l0 + 32, 1);
namespace\__storeI64($l7, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l2 + 216)));
goto B33;
B139:
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 168, $l4);
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B173; }
if ((($l4 !== -5764607523034234880))) { goto B172; }
B173:
namespace\f73(($l2 + 152) & 0xFFFFFFFF);
B172:
if ((((namespace\__loadI64($l2 + 216)) < 1))) { goto B181; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B181:
namespace\__storeI64($l2 + 216, (namespace\__loadI64($l2 + 168)));
namespace\__storeI64($l2 + 208, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 200, (namespace\__loadI64($l2 + 152)));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B125:
if ((($l6 === 1))) { goto B201; }
F884::run(($l2 + 8) & 0xFFFFFFFF, ((($l5 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 144, $l3);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 136, $l4);
namespace\__storeI32($l2 + 132, (namespace\__loadI32($l2 + 12)));
$l8 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 128, $l8);
$l1 = 0;
$l9 = (int)(($l3 < -6917529027641081856));
if ((((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4))) { goto B217; }
$l1 = (int)(((namespace\__loadI32((($l9) ? (($l2 + 128) & 0xFFFFFFFF) : $l8))) === 1851879539));
B217:
if ((($l3 < 1))) { goto B224; }
namespace\f64(($l2 + 128) & 0xFFFFFFFF);
B224:
if ((($l1 === 0))) { goto B200; }
$l3 = (F1029::run($l5));
$t56 = namespace\__loadI64($l2 + 264);
namespace\f346($l5, $l6, $t56);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 8, 1097744);
namespace\__storeI32($l0, 0);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI32($l0 + 28, 0);
namespace\__storeI328($l0 + 32, 1);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 36, ((($l3 & 255) === 1)) ? (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(0))) ? $l1 : 1) : 1);
goto B33;
B201:
$l3 = (F1029::run($l5));
if (((($l3 & 255) !== 1))) { goto B245; }
$t59 = namespace\__loadI64($l2 + 264);
namespace\f346($l5, 1, $t59);
namespace\__storeI32($l0 + 36, 0);
namespace\__storeI32($l0 + 8, 1097744);
namespace\__storeI6432($l0, (($l3 >> 32) & 4294967295));
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI64($l0 + 25, 0);
goto B33;
B245:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l5)));
$l3 = (namespace\__loadI64($l0 + 24));
if ((($l3 > 0))) { goto B267; }
if ((($l3 !== -5764607523034234880))) { goto B266; }
B267:
namespace\f73($l7);
B266:
$t66 = namespace\__loadI64($l2 + 264);
namespace\f346($l5, 1, $t66);
namespace\__storeI32($l0 + 36, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeI32($l0, 0);
goto B33;
B200:
namespace\__storeI64($l2 + 180, 0);
namespace\__storeI32($l2 + 176, 1097744);
namespace\__storeI64($l2 + 188, 0);
$l8 = 0;
namespace\__storeI32($l2 + 196, 0);
$l10 = (namespace\__loadI64($l2 + 264));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l3))) { goto B298; }
$l4 = (F1029::run($l1));
if (((($l4 & 255) !== 1))) { goto B297; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
continue 2;
B298:
namespace\f346($l5, $l6, $l10);
namespace\__storeI32($l0, $l8);
namespace\__storeI32($l0 + 36, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeI64($l7, (namespace\__loadI64($l2 + 176)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l2 + 192)));
goto B33;
B297:
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 120, $l4);
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B329; }
if ((($l4 !== -5764607523034234880))) { goto B328; }
B329:
namespace\f73(($l2 + 104) & 0xFFFFFFFF);
B328:
if ((((namespace\__loadI64($l2 + 192)) < 1))) { goto B337; }
namespace\f64(($l2 + 176) & 0xFFFFFFFF);
B337:
namespace\__storeI64($l2 + 192, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 184, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 104)));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B33:
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
