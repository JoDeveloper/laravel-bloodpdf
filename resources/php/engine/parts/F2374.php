<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2374 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__zero24($l7 + 552);
if (((($l3 & 1) === 0))) { goto B23; }
$l8 = (namespace\__loadF64($l2));
if (($l4 & 1)) { goto B21; }
$l4 = 16;
goto B22;
B23:
$l8 = (namespace\__loadF64($l2 + 8));
if (($l4 & 1)) { goto B21; }
$l4 = 24;
B22:
$t5 = namespace\__loadF64((($l2 + $l4) & 0xFFFFFFFF));
$l8 = $l8 + $t5;
B21:
namespace\f183(($l7 + 312) & 0xFFFFFFFF, $l1, 1234728);
namespace\f190(($l7 + 72) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, 1097744, 0, 0, 0);
$l9 = (namespace\__loadI64($l7 + 88));
namespace\__storeI64($l7 + 544, $l9);
namespace\__storeI64($l7 + 536, (namespace\__loadI64($l7 + 80)));
namespace\__storeI64($l7 + 528, (namespace\__loadI64($l7 + 72)));
if ((((namespace\__loadI328U($l7 + 312)) < 2))) { goto B51; }
namespace\f179(($l7 + 312) & 0xFFFFFFFF);
B51:
namespace\f183(($l7 + 256) & 0xFFFFFFFF, $l1, 1247232);
$l10 = (namespace\f196(($l7 + 256) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l7 + 256)) < 2))) { goto B60; }
namespace\f179(($l7 + 256) & 0xFFFFFFFF);
B60:
namespace\f183(($l7 + 200) & 0xFFFFFFFF, $l1, 1235424);
$l4 = (namespace\__loadI328U($l7 + 208));
$l11 = (namespace\__loadI328U($l7 + 200));
if ((($l11 < 2))) { goto B69; }
namespace\f179(($l7 + 200) & 0xFFFFFFFF);
B69:
$l11 = (int)(($l11 === 1));
namespace\f183(($l7 + 144) & 0xFFFFFFFF, $l1, 1245240);
$l12 = (namespace\__loadI328U($l7 + 144));
$l13 = (int)(($l12 === 1));
$l14 = (namespace\__loadI328U($l7 + 152));
if ((($l12 < 2))) { goto B83; }
namespace\f179(($l7 + 144) & 0xFFFFFFFF);
B83:
$l12 = $l11 & $l4;
$l11 = $l13 & $l14;
namespace\__zero24($l7 + 504);
namespace\f183(($l7 + 448) & 0xFFFFFFFF, $l1, 1247856);
$l15 = (F185::run(($l7 + 448) & 0xFFFFFFFF));
$l5 = $l5 & 1;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B103; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B102; }
F194::run(($l7 + 392) & 0xFFFFFFFF, ($l7 + 448) & 0xFFFFFFFF, $l16);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l1 = (namespace\__loadI328U($l7 + 392));
if ((($l1 === 0))) { goto B101; }
F2376::run(($l7 + 48) & 0xFFFFFFFF, $l3, ($l7 + 392) & 0xFFFFFFFF, $l2);
$l17 = (namespace\__loadF64($l7 + 64));
$l18 = (namespace\__loadF64($l7 + 56));
$l19 = (namespace\__loadF64($l7 + 48));
if ((($l1 === 1))) { goto B121; }
namespace\f179(($l7 + 392) & 0xFFFFFFFF);
B121:
$l1 = (namespace\f74(($l7 + 504) & 0xFFFFFFFF, 24, 3694584805));
namespace\__storeF64($l1 + 16, $l17);
namespace\__storeF64($l1, $l19);
namespace\__storeF64($l1 + 8, ($l5) ? $l17 : $l18);
continue 1;
B103:
if ((((namespace\__loadI328U($l7 + 448)) < 2))) { goto B133; }
namespace\f179(($l7 + 448) & 0xFFFFFFFF);
B133:
if ((((namespace\__loadI64($l7 + 520)) === 0))) { goto B139; }
namespace\f85((namespace\__loadI6432U($l7 + 504)));
B139:
if ((($l9 < 1))) { goto B146; }
namespace\f64(($l7 + 528) & 0xFFFFFFFF);
B146:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 568)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 560)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 552)));
$__bloodpdfEngineG0 = ($l7 + 576) & 0xFFFFFFFF;
return;
B102:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if (((((int)(($l16 === 0))) === 0))) { goto B100; }
namespace\f45(1847292402, 107);
namespace\__trap();
B101:
if (($l11)) { continue 1; }
B100:
$l20 = (namespace\__loadI64($l7 + 512));
if (((($l20 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B170; }
$l1 = $l6 & 1;
if ((($l1 === 0))) { goto B175; }
if ((($l20 === 2))) { goto B169; }
B175:
$l4 = (namespace\__loadI32($l7 + 504));
F2381::run(($l7 + 552) & 0xFFFFFFFF, $l4, $l20, $l3, 0, ($l7 + 528) & 0xFFFFFFFF, $l10, $l12);
if (($l1)) { goto B185; }
namespace\__store24($l7 + 368, 0, 2, 1061616);
$l17 = (namespace\__loadF64($l4));
$t48 = namespace\__loadF64((((($l4 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF));
F2382::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t48, $l8);
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l7 + 24)));
namespace\f192(($l7 + 120) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 136)) < 1))) { goto B203; }
namespace\f64(($l7 + 120) & 0xFFFFFFFF);
B203:
namespace\f187(($l7 + 368) & 0xFFFFFFFF, 1061616, 2, 3694584805);
F2382::run($l7, $l3, $l17, $l8);
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l7 + 104, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l7)));
namespace\f192(($l7 + 96) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 112)) < 1))) { goto B218; }
namespace\f64(($l7 + 96) & 0xFFFFFFFF);
B218:
namespace\f188(($l7 + 552) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 384)) < 1))) { goto B185; }
namespace\f64(($l7 + 368) & 0xFFFFFFFF);
B185:
namespace\f188(($l7 + 552) & 0xFFFFFFFF, 1234296);
goto B169;
B170:
if ((($l20 === 0))) { continue 1; }
B169:
namespace\__storeI64($l7 + 512, 0);
continue 1;
}
}
}
