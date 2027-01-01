<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F525 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f183(($l2 + 552) & 0xFFFFFFFF, $l1, 1235360);
namespace\f190(($l2 + 152) & 0xFFFFFFFF, ($l2 + 552) & 0xFFFFFFFF, 1059668, 0, 5, 0);
namespace\__storeI64($l2 + 544, (namespace\__loadI64($l2 + 168)));
namespace\__storeI64($l2 + 536, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 152)));
if ((((namespace\__loadI328U($l2 + 552)) < 2))) { goto B20; }
namespace\f179(($l2 + 552) & 0xFFFFFFFF);
B20:
F191::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 528) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 776, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l2 + 768, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l2 + 760, (namespace\__loadI64($l2 + 128)));
if ((((namespace\__loadI64($l2 + 544)) < 1))) { goto B33; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B33:
namespace\f183(($l2 + 472) & 0xFFFFFFFF, $l1, 1235000);
namespace\f190(($l2 + 104) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF, 1050626, 0, 4, 0);
namespace\__storeI64($l2 + 464, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 456, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 448, (namespace\__loadI64($l2 + 104)));
if ((((namespace\__loadI328U($l2 + 472)) < 2))) { goto B47; }
namespace\f179(($l2 + 472) & 0xFFFFFFFF);
B47:
F191::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 752, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l2 + 744, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 736, (namespace\__loadI64($l2 + 80)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B60; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B60:
namespace\__store24($l2 + 712, 0, 18, 1091253);
namespace\f192(($l2 + 760) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 776)) < 1))) { goto B71; }
namespace\f64(($l2 + 760) & 0xFFFFFFFF);
B71:
namespace\f187(($l2 + 712) & 0xFFFFFFFF, 1091234, 18, 2388655151);
namespace\f192(($l2 + 736) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 752)) < 1))) { goto B79; }
namespace\f64(($l2 + 736) & 0xFFFFFFFF);
B79:
namespace\f187(($l2 + 712) & 0xFFFFFFFF, 1091894, 1, 2388655151);
namespace\f188($l0, ($l2 + 712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B87; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
B87:
namespace\f183(($l2 + 392) & 0xFFFFFFFF, $l1, 1246832);
namespace\f190(($l2 + 56) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 1059815, 0, 5, 0);
$l3 = (namespace\__loadI64($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI32($l2 + 60));
$l6 = (namespace\__loadI32($l2 + 56));
if ((((namespace\__loadI328U($l2 + 392)) < 2))) { goto B103; }
namespace\f179(($l2 + 392) & 0xFFFFFFFF);
B103:
namespace\__storeI64($l2 + 704, $l3);
namespace\__storeI64($l2 + 696, $l4);
namespace\__storeI32($l2 + 692, $l5);
namespace\__storeI32($l2 + 688, $l6);
namespace\f183(($l2 + 632) & 0xFFFFFFFF, $l1, 1246496);
$l5 = (namespace\__loadI328U($l2 + 632));
if ((($l5 !== 4))) { goto B119; }
$l7 = (F185::run(($l2 + 632) & 0xFFFFFFFF));
if (((((int)(($l7 === 0))) === 0))) { goto B118; }
goto B117;
B119:
if ((($l5 >= 2))) { goto B117; }
goto B116;
B118:
if ((($l3 < 1))) { goto B134; }
namespace\f64(($l2 + 688) & 0xFFFFFFFF);
B134:
namespace\f188($l0, 1234640);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l3))) { goto B141; }
if ((($l3 === 0))) { goto B146; }
namespace\f188($l0, 1244936);
B146:
F194::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 632) & 0xFFFFFFFF, $l3);
namespace\__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 56);
$l8 = (namespace\f196(($l2 + 336) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l2 + 336)) < 2))) { goto B155; }
namespace\f179(($l2 + 336) & 0xFFFFFFFF);
B155:
F209::run(($l2 + 32) & 0xFFFFFFFF, $l8);
$l4 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 328, $l4);
namespace\__storeI64($l2 + 320, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 32)));
namespace\f188($l0, ($l2 + 312) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B170; }
namespace\f64(($l2 + 312) & 0xFFFFFFFF);
B170:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B141:
namespace\f179(($l2 + 632) & 0xFFFFFFFF);
$l6 = 1235912;
goto B115;
B117:
namespace\f179(($l2 + 632) & 0xFFFFFFFF);
B116:
$l5 = 0;
$l9 = (int)(($l3 < -6917529027641081856));
if ((((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 6))) { goto B187; }
$l6 = ($l9) ? (($l2 + 688) & 0xFFFFFFFF) : $l6;
if ((((namespace\f21($l6, 1060157, 6)) === 0))) { goto B186; }
$l5 = (int)(((namespace\f21($l6, 1059919, 6)) === 0));
B187:
if ((($l3 < 1))) { goto B198; }
namespace\f64(($l2 + 688) & 0xFFFFFFFF);
B198:
$l6 = 1234280;
if (($l5)) { goto B115; }
goto B114;
B186:
$l6 = 1235024;
if ((($l3 < 1))) { goto B115; }
namespace\f64(($l2 + 688) & 0xFFFFFFFF);
B115:
namespace\f188($l0, $l6);
B114:
namespace\f183(($l2 + 256) & 0xFFFFFFFF, $l1, 1234832);
$l8 = (namespace\f196(($l2 + 256) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l2 + 256)) < 2))) { goto B218; }
namespace\f179(($l2 + 256) & 0xFFFFFFFF);
B218:
if ((($l8 == (0.0)))) { goto B224; }
namespace\__store24($l2 + 608, 0, 20, 1091104);
F209::run(($l2 + 8) & 0xFFFFFFFF, $l8);
$l3 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 248, $l3);
namespace\__storeI64($l2 + 240, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 232, (namespace\__loadI64($l2 + 8)));
namespace\f192(($l2 + 232) & 0xFFFFFFFF, ($l2 + 608) & 0xFFFFFFFF);
if ((($l3 < 1))) { goto B240; }
namespace\f64(($l2 + 232) & 0xFFFFFFFF);
B240:
namespace\f187(($l2 + 608) & 0xFFFFFFFF, 1091894, 1, 2388655151);
namespace\f188($l0, ($l2 + 608) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 624)) < 1))) { goto B224; }
namespace\f64(($l2 + 608) & 0xFFFFFFFF);
B224:
$__bloodpdfEngineG0 = ($l2 + 784) & 0xFFFFFFFF;
}
}
